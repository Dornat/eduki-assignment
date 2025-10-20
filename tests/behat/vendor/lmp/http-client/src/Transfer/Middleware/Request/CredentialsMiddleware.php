<?php
declare(strict_types=1);

namespace LMP\HttpClient\Transfer\Middleware\Request;

use LMP\Micro\HTTP\RequestContext;
use Psr\Http\Message\RequestInterface;

class CredentialsMiddleware
{
    protected RequestContext $requestContext;

    protected $handler;

    public function __construct(RequestContext $RequestContext, callable $handler)
    {
        $this->requestContext = $RequestContext;
        $this->handler = $handler;
    }

    public function __invoke(RequestInterface $request, array $options)
    {
        if (!isset($options['with_credentials']) || true !== $options['with_credentials']) {
            return ($this->handler)($request, $options);
        }

        if (!$this->requestContext->hasRequest()) {
            return ($this->handler)($request, $options);
        }
        $currentRequest = $this->requestContext->getRequest();
        $authorization = $currentRequest->getHeader('Authorization');

        if (!empty($authorization)) {
            $request = $request->withHeader('Authorization', $authorization);
        }
        $user = $currentRequest->getHeader('X-Oauth-User');

        if (!empty($user)) {
            $request = $request->withHeader('X-Oauth-User', $user);
        }

        return ($this->handler)($request, $options);
    }

    public static function create(RequestContext $requestContext)
    {
        return static fn (callable $handler) => new self($requestContext, $handler);
    }
}
