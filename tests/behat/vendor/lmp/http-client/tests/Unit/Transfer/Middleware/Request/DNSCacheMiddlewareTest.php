<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\Transfer\Middleware\Request;

use GuzzleHttp\Psr7\{Request, Response};
use LMP\HttpClient\HTTPMethod;
use LMP\HttpClient\Transfer\Middleware\Request\DNSCacheMiddleware;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\{RequestInterface, ResponseInterface};

class DNSCacheMiddlewareTest extends TestCase
{
    public function testCreate(): void
    {
        $middleware = DNSCacheMiddleware::create();

        self::assertIsCallable($middleware);
    }

    public function testCredentialsMiddleware(): void
    {
        $sut = DNSCacheMiddleware::create();

        $handler = $sut(function (RequestInterface $request, array $options) {
            self::assertArrayHasKey('curl', $options);
            self::assertArrayHasKey(\CURLOPT_DNS_SHUFFLE_ADDRESSES, $options['curl']);
            self::assertTrue($options['curl'][\CURLOPT_DNS_SHUFFLE_ADDRESSES]);
            self::assertArrayHasKey(\CURLOPT_DNS_USE_GLOBAL_CACHE, $options['curl']);
            self::assertFalse($options['curl'][\CURLOPT_DNS_USE_GLOBAL_CACHE]);

            return new Response();
        });

        $actualResponse = $handler(new Request(HTTPMethod::GET, 'http://example.com'), []);

        self::assertInstanceOf(ResponseInterface::class, $actualResponse);
    }
}
