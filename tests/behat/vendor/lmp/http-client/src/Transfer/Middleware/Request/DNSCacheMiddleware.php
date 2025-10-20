<?php
declare(strict_types=1);

namespace LMP\HttpClient\Transfer\Middleware\Request;

use Psr\Http\Message\RequestInterface;

class DNSCacheMiddleware
{
    protected $handler;

    public function __construct(callable $handler)
    {
        $this->handler = $handler;
    }

    public function __invoke(RequestInterface $request, array $options)
    {
        $options['curl'][\CURLOPT_DNS_SHUFFLE_ADDRESSES] = true;
        $options['curl'][\CURLOPT_DNS_USE_GLOBAL_CACHE] = false;

        return ($this->handler)($request, $options);
    }

    public static function create()
    {
        return static fn (callable $handler) => new self($handler);
    }
}
