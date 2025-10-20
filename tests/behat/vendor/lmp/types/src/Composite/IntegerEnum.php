<?php
declare(strict_types=1);

namespace LMP\Types\Composite;

use \TypeError;
use LMP\Types\Scalar\Integer;

/**
 * @method toInt(): int
 */
abstract class IntegerEnum extends Enum
{
    protected static string $decoratedType = Integer::class;

    /**
     * @throws TypeError
     */
    public static function fromString(string $value): static
    {
        return static::from((int)$value);
    }
}
