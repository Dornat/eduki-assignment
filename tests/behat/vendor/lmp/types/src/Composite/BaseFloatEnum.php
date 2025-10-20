<?php
declare(strict_types=1);

namespace LMP\Types\Composite;

use \TypeError;
use LMP\Types\Scalar\BaseFloat;

/**
 * @method toFloat(): float
 */
abstract class BaseFloatEnum extends Enum
{
    protected static string $decoratedType = BaseFloat::class;

    /**
     * @throws TypeError
     */
    public static function fromString(string $value): static
    {
        return static::from((float)$value);
    }
}
