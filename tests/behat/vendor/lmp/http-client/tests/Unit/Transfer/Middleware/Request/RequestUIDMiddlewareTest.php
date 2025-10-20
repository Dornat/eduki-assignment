<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\Transfer\Middleware\Request;

use GuzzleHttp\Psr7\{Request, Response, ServerRequest};
use LMP\HttpClient\HTTPMethod;
use LMP\HttpClient\Transfer\Middleware\Request\RequestUIDMiddleware;
use LMP\Micro\HTTP\RequestContext;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\{RequestInterface, ResponseInterface};

class RequestUIDMiddlewareTest extends TestCase
{
    public function testCreate(): void
    {
        $requestStack = new RequestContext();

        $middleware = RequestUIDMiddleware::create($requestStack);

        self::assertIsCallable($middleware);
    }

    public function testInvoke(): void
    {
        $requestStack = new RequestContext();
        $requestStack->setRequest(
            (new ServerRequest(HTTPMethod::GET, 'http://example.com', []))
                ->withAttribute('uid', 1)
                ->withAttribute('test', 'test')
        );

        $sut = RequestUIDMiddleware::create($requestStack);

        $handler = $sut(function (RequestInterface $request, array $options) {
            self::assertArrayHasKey('X-Request-ID', $request->getHeaders());
            self::assertArrayNotHasKey('x-test', $request->getHeaders());

            return new Response();
        });
        $actualResponse = $handler(new Request(HTTPMethod::GET, 'http://example.com'), []);

        self::assertInstanceOf(ResponseInterface::class, $actualResponse);
    }
}
