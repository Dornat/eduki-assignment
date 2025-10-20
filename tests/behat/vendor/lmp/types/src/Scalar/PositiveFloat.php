<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class PositiveFloat extends BaseFloat
{
    public static function isValid($value): bool
    {
        return parent::isValid($value) && $value >= 0;
    }
}
