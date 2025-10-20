<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\Transfer\Middleware\Request;

use GuzzleHttp\Psr7\{Request, Response};
use LMP\HttpClient\HTTPMethod;
use LMP\HttpClient\Transfer\Middleware\Request\UserAgentMiddleware;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\{RequestInterface, ResponseInterface};

class UserAgentMiddlewareTest extends TestCase
{
    public function testCreate(): void
    {
        $middleware = UserAgentMiddleware::create('MyApp', '1.0');

        self::assertIsCallable($middleware);
    }

    public function testInvoke(): void
    {
        $sut = UserAgentMiddleware::create('MyApp', '1.0');

        $handler = $sut(function (RequestInterface $request, array $options) {
            self::assertArrayHasKey('User-Agent', $request->getHeaders());
            self::assertEquals('MyApp/1.0', $request->getHeader('User-Agent')[0]);

            return new Response();
        });
        $actualResponse = $handler(new Request(HTTPMethod::GET, 'http://example.com'), []);

        self::assertInstanceOf(ResponseInterface::class, $actualResponse);
    }
}
