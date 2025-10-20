<?php
declare(strict_types=1);

namespace LMP\HttpClient\Transfer\Middleware\Request;

use Psr\Http\Message\RequestInterface;

class UserAgentMiddleware
{
    protected string $appName;

    protected string $appVersion;

    protected $handler;

    public function __construct(string $appName, string $appVersion, callable $handler)
    {
        $this->appName = $appName;
        $this->appVersion = $appVersion;
        $this->handler = $handler;
    }

    public function __invoke(RequestInterface $request, array $options)
    {
        return ($this->handler)($request->withHeader('User-Agent', $this->appName . '/' . $this->appVersion), $options);
    }

    public static function create(string $appName, string $appVersion)
    {
        return static fn (callable $handler) => new self($appName, $appVersion, $handler);
    }
}
