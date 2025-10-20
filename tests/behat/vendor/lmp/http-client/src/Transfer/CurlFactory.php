<?php
declare(strict_types=1);

namespace LMP\HttpClient\Transfer;

use GuzzleHttp\Handler\{CurlFactory as GuzzleCurlFactory, EasyHandle};
use Psr\Http\Message\RequestInterface;
use Swoole\Coroutine;
use Swoole\Coroutine\Channel;

class CurlFactory extends GuzzleCurlFactory
{
    protected ?Channel $pool = null;

    protected bool $coroutineHooksEnabled;

    public function __construct(int $maxHandles, bool $coroutineHooksEnabled = false)
    {
        parent::__construct($maxHandles);
        $this->coroutineHooksEnabled = $coroutineHooksEnabled;
        $this->pool = new Channel($maxHandles);
    }

    public function create(RequestInterface $request, array $options): EasyHandle
    {
        if (isset($options['curl']['body_as_string'])) {
            $options['_body_as_string'] = $options['curl']['body_as_string'];
            unset($options['curl']['body_as_string']);
        }

        $easy = new EasyHandle();
        $easy->request = $request;
        $easy->options = $options;
        $conf = $this->getDefaultConf($easy);
        $this->applyMethod($easy, $conf);
        $this->applyHandlerOptions($easy, $conf);
        $this->applyHeaders($easy, $conf);
        unset($conf['_headers']);

        // Add handler options from the request configuration options
        if (isset($options['curl'])) {
            $conf = \array_replace($conf, $options['curl']);
        }

        $conf[\CURLOPT_HEADERFUNCTION] = $this->createHeaderFn($easy);

        if ($this->coroutineHooksEnabled && Coroutine::getCid() >= 0) {
            if (!$this->pool->isEmpty() && \is_resource($handle = $this->pool->pop(0.1))) {
                $easy->handle = $handle;
            } else {
                $easy->handle = \curl_init();
            }
        } else {
            $easy->handle = $this->handles ? \array_pop($this->handles) : \curl_init();
        }
        \curl_setopt_array($easy->handle, $conf);

        return $easy;
    }

    public function release(EasyHandle $easy): void
    {
        $resource = $easy->handle;
        unset($easy->handle);

        if (Coroutine::getCid() < 0 || ($this->coroutineHooksEnabled && $this->pool->isFull())) {
            \curl_close($resource);
        } else {
            // Remove all callback functions as they can hold onto references
            // and are not cleaned up by curl_reset. Using curl_setopt_array
            // does not work for some reason, so removing each one
            // individually.
            \curl_setopt($resource, \CURLOPT_HEADERFUNCTION, null);
            \curl_setopt($resource, \CURLOPT_READFUNCTION, null);
            \curl_setopt($resource, \CURLOPT_WRITEFUNCTION, null);
            \curl_setopt($resource, \CURLOPT_PROGRESSFUNCTION, null);
            \curl_reset($resource);

            if ($this->coroutineHooksEnabled) {
                $this->pool->push($resource);
            } else {
                $this->handles[] = $resource;
            }
        }
    }
}
