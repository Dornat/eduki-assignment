<?php
declare(strict_types=1);

namespace LMP\ApiTests;

use \Throwable;
use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\{PyStringNode, TableNode};
use GuzzleHttp\Client;
use GuzzleHttp\{Psr7\Request, RequestOptions};
use LMP\Types\Scalar\NotEmptyString;
use LMP\{IntegrationTests\IntegrationApiTrait, Json\Json};

abstract class RestApiContext implements Context
{
    use IntegrationApiTrait;

    protected Request $lastRequest;

    protected static string $appName = 'lmp';

    protected static Client $httpClient;

    /**
     * @BeforeSuite
     */
    public static function registerHttpClient(): void
    {
        static::$httpClient = new Client(['http_errors' => false, 'base_uri' => 'http://' . static::$appName . ':6000']);

        while (true) {
            try {
                $response = static::$httpClient->request('GET', '/maintenance/heartbeat');

                if (200 === $response->getStatusCode()) {
                    break;
                }
            } catch (Throwable $exception) {
                echo $exception->getMessage(), \PHP_EOL;
            }
            \sleep(1);
        }
    }

    /**
     * @When /^I request "(GET|HEAD|PUT|POST|DELETE|PATCH) ([^"]*)"$/
     */
    public function iRequest(string $httpMethod, string $resource): void
    {
        $this->request($httpMethod, $this->replacePlaceHolder($resource), []);
    }

    /**
     * @When /^I request "(GET|HEAD|PUT|POST|DELETE|PATCH) ([^"]*)" with payload:$/
     */
    public function iRequestWithPayload(string $httpMethod, string $resource, TableNode $payload): void
    {
        $resource = $this->replacePlaceHolder($resource);
        $data = $this->parseTableNode($payload);
        $this->request($httpMethod, $resource, [RequestOptions::JSON => $this->replaceBodyPlaceHolders($data)]);
    }

    /**
     * @When /^I request "(GET|HEAD|PUT|POST|DELETE|PATCH) ([^"]*)" with json payload:$/
     */
    public function iRequestWithJsonPayload(string $httpMethod, string $resource, PyStringNode $payload): void
    {
        $requestBody = Json::decode(new NotEmptyString($payload->getRaw()))->getValue();

        $this->request($httpMethod, $resource, [RequestOptions::JSON => $this->replaceBodyPlaceHolders($requestBody)]);
    }

    /**
     * @Then /^I send graphql query to "(GET|HEAD|PUT|POST|DELETE|PATCH) ([^"]*)":$/
     */
    public function iSendGraphqlQueryTo(string $method, string $endpoint, PyStringNode $payload): void
    {
        $this->lastRequest = new Request($method, $this->replacePlaceHolder($endpoint), $this->requestHeaders + ['Content-Type' => 'application/graphql'], $this->replacePlaceHolder((string)$payload));
        $this->saveResponse(static::$httpClient->send($this->lastRequest));
    }

    protected function request(string $httpMethod, string $resource, array $fields): void
    {
        $this->lastRequest = new Request($httpMethod, $this->replacePlaceHolder($resource), $this->requestHeaders + ['Content-Type' => 'application/json'], isset($fields['json']) ? Json::encode($fields['json'])->getValue() : '');
        $this->saveResponse(static::$httpClient->send($this->lastRequest));
    }

    protected function replaceBodyPlaceHolders(array $body): array
    {
        return \array_map(fn ($item) => \is_array($item) ? $this->replaceBodyPlaceHolders($item) : (\is_string($item) ? $this->replacePlaceHolder($item) : $item), $body);
    }
}
