<?php
declare(strict_types=1);

namespace LMP\Vouchers\Tests\Formatter;

use Behat\Behat\Output\ServiceContainer\Formatter\PrettyFormatterFactory;
use Behat\Testwork\Exception\ServiceContainer\ExceptionExtension;
use Behat\Testwork\Output\ServiceContainer\OutputExtension;
use Symfony\Component\DependencyInjection\{ContainerBuilder, Definition, Reference};

class CleanPrettyFormatterFactory extends PrettyFormatterFactory
{
    protected function loadFormatter(ContainerBuilder $container): void
    {
        $definition = new Definition('Behat\Behat\Output\Statistics\TotalStatistics');
        $container->setDefinition('output.pretty.statistics', $definition);

        $definition = new Definition('Behat\Testwork\Output\NodeEventListeningFormatter', [
            'clean_pretty',
            'Prints the feature without comments.',
            [
                'timer' => true,
                'expand' => false,
                'paths' => false,
                'multiline' => true,
            ],
            $this->createOutputPrinterDefinition(),
            new Definition('Behat\Testwork\Output\Node\EventListener\ChainEventListener', [
                [
                    $this->rearrangeBackgroundEvents(
                        new Reference(self::ROOT_LISTENER_ID)
                    ),
                    new Definition('Behat\Behat\Output\Node\EventListener\Statistics\StatisticsListener', [
                        new Reference('output.pretty.statistics'),
                        new Reference('output.node.printer.pretty.statistics'),
                    ]),
                    new Definition('Behat\Behat\Output\Node\EventListener\Statistics\ScenarioStatsListener', [
                        new Reference('output.pretty.statistics'),
                    ]),
                    new Definition('Behat\Behat\Output\Node\EventListener\Statistics\StepStatsListener', [
                        new Reference('output.pretty.statistics'),
                        new Reference(ExceptionExtension::PRESENTER_ID),
                    ]),
                ],
            ]
            ),
        ]);
        $definition->addTag(OutputExtension::FORMATTER_TAG, ['priority' => 100]);
        $container->setDefinition(OutputExtension::FORMATTER_TAG . '.clean_pretty', $definition);
    }
}
