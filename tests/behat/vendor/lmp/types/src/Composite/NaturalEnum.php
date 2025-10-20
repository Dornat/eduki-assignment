<?php
declare(strict_types=1);

namespace LMP\Types\Composite;

use LMP\Types\Scalar\Natural;

/**
 * @method toInt(): int
 */
abstract class NaturalEnum extends IntegerEnum
{
    protected static string $decoratedType = Natural::class;
}
