<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class Natural extends PositiveInteger
{
    public static function isValid($value): bool
    {
        return parent::isValid($value) && $value > 0;
    }
}
