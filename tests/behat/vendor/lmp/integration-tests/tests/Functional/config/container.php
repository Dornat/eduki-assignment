<?php
declare(strict_types=1);

use LMP\Micro\Parameters\{EnvParametersBag, ParameterBag, RecursiveWrappingParametersBag};
use LMP\Yaml\Config\Loader\YamlFileLoader;

$parameters = new RecursiveWrappingParametersBag(new EnvParametersBag(), new ParameterBag([
    'kernel.app_name' => 'lmp-tests',
    'kernel.app_version' => 'dev',
]));
$container = YamlFileLoader::load(__DIR__ . \DIRECTORY_SEPARATOR . 'config.yml', $parameters);

return $container;
