<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\Transfer\Middleware\Request;

use GuzzleHttp\Psr7\{Request, Response, ServerRequest};
use LMP\HttpClient\HTTPMethod;
use LMP\HttpClient\Transfer\Middleware\Request\RequestHeadersProxyMiddleware;
use LMP\Micro\HTTP\RequestContext;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\{RequestInterface, ResponseInterface};

class RequestHeadersProxyMiddlewareTest extends TestCase
{
    public function testCreate(): void
    {
        $requestStack = new RequestContext();

        $middleware = RequestHeadersProxyMiddleware::create($requestStack, 'x-test');

        self::assertIsCallable($middleware);
    }

    public function testInvoke(): void
    {
        $requestStack = new RequestContext();
        $requestStack->setRequest(new ServerRequest(HTTPMethod::GET, 'http://example.com', [
            'x-log-level-debug' => 1,
            'X-Log-Level-INFO' => 2,
            'x-test' => 'test',
        ]));

        $sut = RequestHeadersProxyMiddleware::create($requestStack, 'x-log-level');

        // Call and check
        $handler = $sut(function (RequestInterface $request, array $options) {
            self::assertArrayHasKey('x-log-level-debug', $request->getHeaders());
            self::assertArrayHasKey('X-Log-Level-INFO', $request->getHeaders());
            self::assertArrayNotHasKey('x-test', $request->getHeaders());

            return new Response();
        });
        $actualResponse = $handler(new Request(HTTPMethod::GET, 'http://example.com'), []);

        self::assertInstanceOf(ResponseInterface::class, $actualResponse);
    }
}
