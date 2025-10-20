<?php
declare(strict_types=1);

namespace LMP\HttpClient\Transfer\Middleware;

use \Throwable;
use GuzzleHttp\Exception\ConnectException;
use LMP\HttpClient\HTTPMethod;
use Psr\Http\Message\{RequestInterface, ResponseInterface};
use Psr\Log\LoggerInterface;

class DefaultRetryDecider
{
    public static function decide(LoggerInterface $logger, int $connectionAttempts = 3, bool $retryNonIdempotent = false): callable
    {
        return static function (int $retries, RequestInterface $request, ?ResponseInterface $response = null, ?Throwable $exception = null) use ($logger, $connectionAttempts, $retryNonIdempotent) {
            if ($response instanceof ResponseInterface && $response->getStatusCode() < 500) {
                return false;
            }

            if (++$retries >= $connectionAttempts) {
                $logger->debug("Not retrying request since retry attempts limit was exhausted (attempts: $connectionAttempts)");

                return false;
            }

            if ($exception instanceof Throwable && \str_contains($exception->getMessage(), 'Connection reset by peer')) {
                $logger->debug('Retrying request since a "Connection reset by peer" error occurred.', ['exception_message' => $exception->getMessage()]);

                return true;
            }

            if ($exception instanceof ConnectException || (\class_exists($ringExceptionClassName = 'GuzzleHttp\\Ring\\Exception\\RingException') && $exception instanceof $ringExceptionClassName)) {
                $logger->debug('Retrying request because of a connection error', ['exception_message' => $exception->getMessage()]);

                return true;
            }

            if ('application/graphql' === $request->getHeaderLine('content-type') && \str_ends_with((string)$request->getUri(), '/query')) {
                $logger->debug('Retrying request because it\'s a GraphQL request');

                return true;
            }

            if (!$retryNonIdempotent && HTTPMethod::GET !== \strtoupper($request->getMethod())) {
                $logger->debug("Not retrying request since it's a {$request->getMethod()} request.");

                return false;
            }

            return true;
        };
    }

    public static function getInterval(int $connectionInterval = 200): callable
    {
        return static fn (int $retries) => $retries * $connectionInterval;
    }
}
