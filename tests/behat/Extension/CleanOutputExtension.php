<?php
declare(strict_types=1);

namespace LMP\Vouchers\Tests\Extension;

use Behat\Testwork\ServiceContainer\{Extension, ExtensionManager};
use LMP\Vouchers\Tests\Formatter\CleanPrettyFormatterFactory;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class CleanOutputExtension implements Extension
{
    public function getConfigKey(): string
    {
        return 'output_decorate';
    }

    public function load(ContainerBuilder $container, array $config): void
    {
        $factory = new CleanPrettyFormatterFactory();
        $factory->buildFormatter($container);
    }

    public function process(ContainerBuilder $container)
    {
    }

    public function initialize(ExtensionManager $extensionManager)
    {
    }

    public function configure(ArrayNodeDefinition $builder)
    {
    }
}
