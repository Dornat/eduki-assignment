<?php
declare(strict_types=1);

namespace LMP\ApiTests\Tests;

use Behat\Gherkin\Node\{PyStringNode, TableNode};
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\{Request, Response};
use LMP\ApiTests\RestApiContext;
use PHPUnit\Framework\TestCase;

class RestApiContextTest extends TestCase
{
    public function testIRequest()
    {
        $mock = static::createMock(Client::class);

        $instance = new class($mock) extends RestApiContext {
            public function __construct(Client $client)
            {
                static::$httpClient = $client;
            }
        };
        $mock->expects(static::once())->method('send')->willReturnCallback(function (Request $request) {
            static::assertSame('application/json', $request->getHeaderLine('Content-Type'));
            static::assertSame('GET', $request->getMethod());
            static::assertSame('/1', (string)$request->getUri());

            return new Response();
        });
        $instance->iRequest('GET', '/1');
    }

    public function testIRequestWithPayload()
    {
        $mock = static::createMock(Client::class);

        $instance = new class($mock) extends RestApiContext {
            public function __construct(Client $client)
            {
                static::$httpClient = $client;
            }
        };
        $mock->expects(static::once())->method('send')->willReturnCallback(function (Request $request) {
            static::assertSame('application/json', $request->getHeaderLine('Content-Type'));
            static::assertSame('POST', $request->getMethod());
            static::assertSame('/update', (string)$request->getUri());
            static::assertSame('{"name":"jeffrey","email":"jeffrey@mail.com"}', $request->getBody()->getContents());

            return new Response();
        });
        $instance->iRequestWithPayload('POST', '/update', new TableNode([
            ['name', 'jeffrey'],
            ['email', 'jeffrey@mail.com'],
        ]));
    }

    public function testIRequestWithJsonPayload()
    {
        $mock = static::createMock(Client::class);

        $instance = new class($mock) extends RestApiContext {
            public function __construct(Client $client)
            {
                static::$httpClient = $client;
            }
        };
        $mock->expects(static::once())->method('send')->willReturnCallback(function (Request $request) {
            static::assertSame('application/json', $request->getHeaderLine('Content-Type'));
            static::assertSame('POST', $request->getMethod());
            static::assertSame('/update', (string)$request->getUri());
            static::assertSame('{"name":"jeffrey","email":"jeffrey@mail.com"}', $request->getBody()->getContents());

            return new Response();
        });
        $instance->iRequestWithJsonPayload('POST', '/update', new PyStringNode(['{"name":"jeffrey","email":"jeffrey@mail.com"}'], 0));
    }

    public function testISendGraphqlQuery()
    {
        $mock = static::createMock(Client::class);

        $instance = new class($mock) extends RestApiContext {
            public function __construct(Client $client)
            {
                static::$httpClient = $client;
            }
        };
        $mock->expects(static::once())->method('send')->willReturnCallback(function (Request $request) {
            static::assertSame('application/graphql', $request->getHeaderLine('Content-Type'));
            static::assertSame('POST', $request->getMethod());
            static::assertSame('/query', (string)$request->getUri());

            static::assertSame('{users(filter: {id: 1}} {name}', $request->getBody()->getContents());

            return new Response();
        });
        $instance->iSendGraphqlQueryTo('POST', '/query', new PyStringNode([
            '{users(filter: {id: 1}} {name}',
        ], 0));
    }
}
