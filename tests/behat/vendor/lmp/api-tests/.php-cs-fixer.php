<?php

require_once __DIR__ . '/vendor/lmp/coding-standard/src/Config.php';

$finder = (new PhpCsFixer\Finder())
    ->in([__DIR__ . '/src', __DIR__ . '/tests'])
    ->name('*.php');

return (new LMP\CodingStandard\Config())
    ->setFinder($finder);
