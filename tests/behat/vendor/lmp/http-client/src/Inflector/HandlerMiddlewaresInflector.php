<?php
declare(strict_types=1);

namespace LMP\HttpClient\Inflector;

use GuzzleHttp\HandlerStack;
use League\Container\Container;

class HandlerMiddlewaresInflector
{
    protected static array $resolved = [];

    public static function registerMiddlewares(HandlerStack $handler, Container $container): void
    {
        $hash = \spl_object_hash($handler);

        if (isset(static::$resolved[$hash])) {
            return;
        }

        foreach ($container->get('http_client.middleware') as $middleware) {
            $handler->push($middleware);
        }
        static::$resolved[$hash] = true;
    }
}
