<?php
declare(strict_types=1);

namespace LMP\CommonApiTests;

use League\Container\Container;
use LMP\Micro\Parameters\{EnvParametersBag, ParameterBag, RecursiveWrappingParametersBag};
use LMP\Yaml\Config\Loader\YamlFileLoader;

/**
 * In case you want to use the main app's container in tests.
 *
 * But if you can, it's better to use a separate container (via roave/behat-psr11extension package).
 */
trait ContainerTrait
{
    protected static Container $container;

    public static function setupDiContainer(): void
    {
        if (!isset(static::$container)) {
            $parameters = new RecursiveWrappingParametersBag(new EnvParametersBag(), new ParameterBag([
                'kernel.app_name' => 'lmp',
                'kernel.app_version' => 'dev',
            ]));
            static::$container = YamlFileLoader::load('/tmp/config/config.yml', $parameters);
        }
    }
}
