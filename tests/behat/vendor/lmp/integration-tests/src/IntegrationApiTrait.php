<?php
declare(strict_types=1);

namespace LMP\IntegrationTests;

use Behat\Gherkin\Node\TableNode;
use GuzzleHttp\{Client as HttpClient, RequestOptions};
use LMP\Types\Scalar\NotEmptyString;
use LMP\{CommonApiTests\ResponseTrait, Json\Json};
use PHPUnit\Framework\Assert;
use Psr\Http\Message\ResponseInterface;

trait IntegrationApiTrait
{
    use ResponseTrait;

    protected static HttpClient $httpClient;

    protected array $requestHeaders = [];

    protected ?ResponseInterface $lastResponse = null;

    /**
     * @BeforeSuite
     */
    public static function registerHttpClient(): void
    {
        static::$httpClient = static::createHttpClient();
    }

    /**
     * @Given /^I have a ([^ ]*) "([^"]*)" with the following data:$/
     */
    public function iHaveAWithTheFollowingData(string $type, string $placeholder, TableNode $table): void
    {
        $type = "{$type}s";
        $data = $this->parseTableNode($table);

        $this->saveResponse(
            static::$httpClient->request(
                'POST',
                "http://$type:6000/create",
                [
                    RequestOptions::JSON => $data,
                    RequestOptions::HEADERS => $this->requestHeaders,
                ]
            )
        );
        $this->theResponseStatusCodeShouldBe(200);
        $this->setPlaceHolder($placeholder, (int)$this->lastResponsePayload['id']);
    }

    /**
     * @Given /^I set the "([^"]*)" header to be "([^"]*)"$/
     */
    public function iSetTheHeaderToBe(string $headerName, string $value): void
    {
        $this->requestHeaders[$headerName] = $this->replacePlaceHolder($value);
    }

    /**
     * @Then /^I request a ([^ ]*) with id "([^"]*)"$/
     */
    public function iRequestAWithId(string $type, string $id): void
    {
        $id = $this->replacePlaceHolder($id);
        $this->saveResponse(
            static::$httpClient->request(
                'GET',
                "http://{$type}s:6000/{$id}",
                [
                    RequestOptions::HEADERS => $this->requestHeaders,
                ]
            )
        );
        $this->theResponseStatusCodeShouldBe(200);
    }

    /**
     * @Then /^the response status code should be (?P<code>\d+)$/
     */
    public function theResponseStatusCodeShouldBe(int $expectedStatusCode): void
    {
        Assert::assertNotNull($this->lastResponse);
        Assert::assertEquals($expectedStatusCode,
            $this->lastResponse->getStatusCode(),
            \sprintf('Expected status code "%s" does not match observed status code "%s"', $expectedStatusCode, $this->lastResponse->getStatusCode())
        );
    }

    protected static function createHttpClient(array $options = []): HttpClient
    {
        return new HttpClient($options);
    }

    protected function saveResponse(ResponseInterface $response): void
    {
        $this->lastResponse = $response;
        $body = $this->lastResponse->getBody();
        $body->rewind();
        $this->lastResponseContent = $body->getContents();

        if ($response->hasHeader('Content-Type')) {
            $contentType = $response->getHeader('Content-Type')[0];

            switch (true) {
                case \str_contains($contentType, 'application/json'):
                    $this->lastResponsePayload = Json::decode(new NotEmptyString($this->lastResponseContent))->getValue() ?? [];

                    break;
                case \str_contains($contentType, 'application/xml') || \str_contains($contentType, 'text/xml'):
                    $this->lastResponsePayload = \iterator_to_array(\simplexml_load_string($this->lastResponseContent));

                    break;
            }
        }
    }
}
