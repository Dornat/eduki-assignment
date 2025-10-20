<?php
declare(strict_types=1);

namespace LMP\HttpClient\Transfer\Middleware\Request;

use LMP\Micro\HTTP\RequestContext;
use Psr\Http\Message\RequestInterface;

class RequestHeadersProxyMiddleware
{
    protected RequestContext $requestContext;

    protected $handler;

    protected string $headerPrefix;

    protected function __construct(RequestContext $requestContext, string $headerPrefix, callable $handler)
    {
        $this->requestContext = $requestContext;
        $this->headerPrefix = $headerPrefix;
        $this->handler = $handler;
    }

    public function __invoke(RequestInterface $request, array $options)
    {
        if ($this->requestContext->hasRequest()) {
            foreach ($this->requestContext->getRequest()->getHeaders() as $name => $value) {
                if (\str_starts_with(\strtolower($name), $this->headerPrefix)) {
                    $request = $request->withHeader($name, $value);
                }
            }
        }

        return ($this->handler)($request, $options);
    }

    public static function create(RequestContext $requestStack, string $headerPrefix): callable
    {
        return static fn (callable $handler) => new self($requestStack, $headerPrefix, $handler);
    }
}
