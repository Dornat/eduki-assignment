<?php
declare(strict_types=1);

namespace LMP\IntegrationTests\Tests\Functional\Context;

use \Exception;
use \Throwable;
use Behat\Behat\Context\Context;
use GuzzleHttp\Client;
use LMP\IntegrationTests\IntegrationApiTrait;
use PHPUnit\Framework\Assert;
use Psr\Log\LoggerInterface;

class FeatureContext implements Context
{
    use IntegrationApiTrait;

    protected LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
        $this->preflightCheck();
    }

    /**
     * @Then /^the response headers should contain "([^"]*)" with the value "([^"]*)"$/
     */
    public function theResponseHeadersShouldContainWithTheValue(string $headerName, string $value): void
    {
        Assert::assertNotNull($this->lastResponse);
        $responseArray = $this->parseWireMockHeadersResponse($this->lastResponseContent);
        Assert::assertArrayHasKey($headerName, $responseArray);
        Assert::assertEquals($value, $responseArray[$headerName]);
    }

    protected function preflightCheck(): void
    {
        $client = new Client(['http_errors' => false, 'base_uri' => 'http://users:6000']);
        $attempts = 10;

        while (--$attempts >= 0) {
            try {
                if (200 === $client->request('GET', '/maintenance/heartbeat')->getStatusCode()) {
                    return;
                }
            } catch (Throwable $exception) {
            }
            \sleep(1);
        }

        throw new Exception('Could not connect to users');
    }

    protected function parseWireMockHeadersResponse(string $body): array
    {
        $string = \html_entity_decode(\trim($body, '{}'));
        $pairs = \explode(', ', $string);
        $headers = [];

        foreach ($pairs as $pair) {
            [$key, $value] = \explode('=', $pair);
            $headers[$key] = $value;
        }

        return $headers;
    }
}
