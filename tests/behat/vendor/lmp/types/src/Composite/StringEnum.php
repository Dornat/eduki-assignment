<?php
declare(strict_types=1);

namespace LMP\Types\Composite;

use LMP\Types\Scalar\NotEmptyString;

abstract class StringEnum extends Enum
{
    protected static string $decoratedType = NotEmptyString::class;

    public function __toString(): string
    {
        return $this->value->__toString();
    }
}
