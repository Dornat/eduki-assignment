<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\Inflector;

use \ReflectionProperty;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\ServerRequest;
use League\Container\Container;
use LMP\HttpClient\HTTPMethod;
use LMP\HttpClient\Inflector\HandlerMiddlewaresInflector;
use LMP\HttpClient\Transfer\Middleware\Request\{CredentialsMiddleware, UserAgentMiddleware};
use LMP\Micro\HTTP\RequestContext;
use PHPUnit\Framework\TestCase;

class HandlerMiddlewaresInflectorTest extends TestCase
{
    public function testRegisterMiddlewares(): void
    {
        $handlerStack = new HandlerStack();
        $container = new Container();

        $requestStack = new RequestContext();
        $requestStack->setRequest(new ServerRequest(HTTPMethod::GET, 'http://example.com', [
            'Authorization' => 'somelongauth',
            'X-Oauth-User' => 2,
        ]));

        $credentialsMiddleware = CredentialsMiddleware::create($requestStack);
        $userAgentMiddleware = UserAgentMiddleware::create('MyApp', '1.0');

        $middlewares = [$credentialsMiddleware, $userAgentMiddleware];
        $container->add('http_client.middleware', $middlewares);

        HandlerMiddlewaresInflector::registerMiddlewares($handlerStack, $container);

        $reflector = new ReflectionProperty(HandlerStack::class, 'stack');
        $reflector->setAccessible(true);
        $stack = $reflector->getValue($handlerStack);
        $expectedCount = \count($middlewares);
        $actualCount = \count($stack);

        $this->assertEquals($expectedCount, $actualCount);
    }
}
