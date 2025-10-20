<?php

require_once __DIR__ . '/vendor/lmp/coding-standard/src/Config.php';

return LMP\CodingStandard\Config::create()
    ->setFinder(PhpCsFixer\Finder::create()->files()->in([__DIR__ . '/src', __DIR__ . '/tests'])->name('*.php'));
