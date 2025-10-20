<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class World extends BaseString
{
    public static function isValid($value): bool
    {
        return 1 === \preg_match('/^[A-Za-z]{2}$/', $value);
    }
}
