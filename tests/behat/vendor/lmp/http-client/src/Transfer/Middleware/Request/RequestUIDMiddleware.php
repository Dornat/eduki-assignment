<?php
declare(strict_types=1);

namespace LMP\HttpClient\Transfer\Middleware\Request;

use LMP\Micro\HTTP\RequestContext;
use Psr\Http\Message\RequestInterface;

class RequestUIDMiddleware
{
    protected RequestContext $requestContext;

    protected $handler;

    public function __construct(RequestContext $requestContext, callable $handler)
    {
        $this->requestContext = $requestContext;
        $this->handler = $handler;
    }

    public function __invoke(RequestInterface $request, array $options)
    {
        if (!$this->requestContext->hasRequest()) {
            return ($this->handler)($request, $options);
        }
        $uid = $this->requestContext->getRequest()->getAttribute('uid');

        return !empty($uid) ? ($this->handler)($request->withHeader('X-Request-ID', (string)$uid), $options) : ($this->handler)($request, $options);
    }

    public static function create(RequestContext $requestStack)
    {
        return static fn (callable $handler) => new self($requestStack, $handler);
    }
}
