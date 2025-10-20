<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\Transfer\Middleware\Request;

use GuzzleHttp\Psr7\{Request, Response, ServerRequest};
use LMP\HttpClient\HTTPMethod;
use LMP\HttpClient\Transfer\Middleware\Request\CredentialsMiddleware;
use LMP\Micro\HTTP\RequestContext;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\{RequestInterface, ResponseInterface};

class CredentialsMiddlewareTest extends TestCase
{
    public function testCreate(): void
    {
        $requestStack = new RequestContext();

        $middleware = CredentialsMiddleware::create($requestStack);

        self::assertIsCallable($middleware);
    }

    public function testCredentialsMiddleware(): void
    {
        // Testing with enabled credentials
        $requestStackWithCredentials = new RequestContext();
        $requestStackWithCredentials->setRequest(new ServerRequest(HTTPMethod::GET, 'http://example.com', [
            'Authorization' => 'somelongauth',
            'X-Oauth-User' => 2,
            'x-test' => 'test',
        ]));
        $optionsWithCredentials = ['with_credentials' => true];
        $sutWithCredentials = CredentialsMiddleware::create($requestStackWithCredentials);

        $handlerWithCredentials = $sutWithCredentials(function (RequestInterface $request, array $options) {
            self::assertArrayHasKey('Authorization', $request->getHeaders());
            self::assertArrayHasKey('X-Oauth-User', $request->getHeaders());
            self::assertArrayNotHasKey('x-test', $request->getHeaders());

            return new Response();
        });
        $actualResponse = $handlerWithCredentials(new Request(HTTPMethod::GET, 'http://example.com'), $optionsWithCredentials);

        self::assertInstanceOf(ResponseInterface::class, $actualResponse);

        // Testing with disabled credentials
        $requestStackWithoutCredentials = new RequestContext();
        $requestStackWithoutCredentials->setRequest(new ServerRequest(HTTPMethod::GET, 'http://example.com', [
            'Authorization' => 'somelongauth',
            'X-Oauth-User' => 2,
        ]));
        $optionsWithoutCredentials = ['with_credentials' => false];
        $sutWithoutCredentials = CredentialsMiddleware::create($requestStackWithoutCredentials);

        $handlerWithoutCredentials = $sutWithoutCredentials(function (RequestInterface $request, array $options) {
            self::assertArrayNotHasKey('Authorization', $request->getHeaders());
            self::assertArrayNotHasKey('X-Oauth-User', $request->getHeaders());

            return new Response();
        });
        $actualResponse = $handlerWithoutCredentials(new Request(HTTPMethod::GET, 'http://example.com'), $optionsWithoutCredentials);

        self::assertInstanceOf(ResponseInterface::class, $actualResponse);
    }
}
