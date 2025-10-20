<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Unit\Transfer\Middleware;

use \Exception;
use GuzzleHttp\{Exception\ConnectException, Psr7\Request, Psr7\Response};
use LMP\HttpClient\Transfer\Middleware\DefaultRetryDecider;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class DefaultRetryDeciderTest extends TestCase
{
    public function testRetryOnServerError(): void
    {
        $decider = DefaultRetryDecider::decide(new NullLogger());
        $request = new Request('GET', 'http://example.com');
        $response = new Response(500);

        $this->assertTrue($decider(0, $request, $response));
    }

    public function testNoRetryOnClientError(): void
    {
        $decider = DefaultRetryDecider::decide(new NullLogger());
        $request = new Request('GET', 'http://example.com');
        $response = new Response(400);

        $this->assertFalse($decider(0, $request, $response));
    }

    public function testRetryOnConnectionException(): void
    {
        $decider = DefaultRetryDecider::decide(new NullLogger());
        $request = new Request('GET', 'http://example.com');
        $exception = new ConnectException('Error Communicating with Server', $request);

        $this->assertTrue($decider(0, $request, null, $exception));
    }

    public function testNoRetryWhenLimitReached(): void
    {
        $logger = new NullLogger();
        $decider = DefaultRetryDecider::decide($logger, 4);
        $request = new Request('GET', 'http://example.com');
        $exception = new ConnectException('Error Communicating with Server', $request);

        $this->assertTrue($decider(0, $request, null, $exception));
        $this->assertTrue($decider(1, $request, null, $exception));
        $this->assertTrue($decider(2, $request, null, $exception));
        $this->assertFalse($decider(3, $request, null, $exception));
    }

    public function testRetryOnSpecificConnectionError(): void
    {
        $logger = new NullLogger();
        $decider = DefaultRetryDecider::decide($logger);
        $request = new Request('GET', 'http://example.com');
        $exception = new Exception('Connection reset by peer');

        $this->assertTrue($decider(0, $request, null, $exception));
    }

    public function testNoRetryForNonIdempotentRequests(): void
    {
        $logger = new NullLogger();
        $decider = DefaultRetryDecider::decide($logger, 3, false);
        $request = new Request('POST', 'http://example.com');

        $this->assertFalse($decider(0, $request));
    }

    public function testRetryForGraphQLRequests(): void
    {
        $logger = new NullLogger();
        $decider = DefaultRetryDecider::decide($logger);
        $request = new Request('POST', 'http://example.com/query', ['Content-Type' => 'application/graphql']);

        $this->assertTrue($decider(0, $request));
    }

    public function testNoRetryOnSuccessfulResponse(): void
    {
        $logger = new NullLogger();
        $decider = DefaultRetryDecider::decide($logger);
        $request = new Request('GET', 'http://example.com');
        $response = new Response(200);

        $this->assertFalse($decider(0, $request, $response));
    }

    public function testGetInterval(): void
    {
        $getInterval = DefaultRetryDecider::getInterval();
        $this->assertEquals(200, $getInterval(1));
        $this->assertEquals(400, $getInterval(2));
    }

    public function testGetIntervalWithCustomInterval(): void
    {
        $getInterval = DefaultRetryDecider::getInterval(100);
        $this->assertEquals(100, $getInterval(1));
        $this->assertEquals(200, $getInterval(2));
    }
}
