<?php
declare(strict_types=1);

namespace LMP\IntegrationTests\Tests\Unit;

use Behat\Gherkin\Node\TableNode;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use LMP\IntegrationTests\IntegrationApiTrait;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

class IntegrationApiTraitTest extends TestCase
{
    use IntegrationApiTrait;

    private $traitConsumer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->traitConsumer = new class {
            use IntegrationApiTrait;

            public function setMockHttpClient($mockHttpClient)
            {
                self::$httpClient = $mockHttpClient;
            }

            public function getHeaders(): array
            {
                return $this->requestHeaders;
            }

            public function getNewHttpClient(): Client
            {
                return $this->createHttpClient();
            }

            public function getLastResponseStatusCode(): ?int
            {
                return $this->lastResponse ? $this->lastResponse->getStatusCode() : null;
            }

            public function getLastResponse(): ?ResponseInterface
            {
                return $this->lastResponse;
            }
        };

        $mockHttpClient = $this->createMock(Client::class);
        $mockHttpClient->method('request')
            ->willReturn(new Response(200, ['Content-Type' => 'application/json'], '{"id": 123, "result": "success"}'));
        $this->traitConsumer->setMockHttpClient($mockHttpClient);
    }

    public function testHeadersAreSet(): void
    {
        $testHeader = 'testHeader';
        $value = 'testValue';

        $this->traitConsumer->iSetTheHeaderToBe($testHeader, $value);
        $headers = $this->traitConsumer->getHeaders();

        self::assertArrayHasKey($testHeader, $headers);
        self::assertEquals($value, $headers[$testHeader]);
    }

    public function testCreateHttpClient(): void
    {
        $client = $this->traitConsumer->getNewHttpClient();
        self::assertInstanceOf(Client::class, $client);
    }

    public function testIHaveAWithTheFollowingData(): void
    {
        $tableNode = $this->createMock(TableNode::class);
        $tableNode->method('getRowsHash')->willReturn(['key' => 'value']);

        $this->traitConsumer->iHaveAWithTheFollowingData('type', 'placeholder', $tableNode);

        $statusCode = $this->traitConsumer->getLastResponse()->getStatusCode();
        self::assertEquals(200, $statusCode);
    }

    public function testIRequestAWithId(): void
    {
        $this->traitConsumer->iRequestAWithId('entityType', '123');

        $statusCode = $this->traitConsumer->getLastResponse()->getStatusCode();
        self::assertEquals(200, $statusCode);

        $responseBody = (string) $this->traitConsumer->getLastResponse()->getBody();
        $responseData = \json_decode($responseBody, true);

        self::assertArrayHasKey('result', $responseData);
        self::assertEquals('success', $responseData['result']);
    }
}
