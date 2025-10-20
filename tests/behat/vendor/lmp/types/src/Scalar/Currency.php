<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class Currency extends BaseString
{
    public static function isValid($value): bool
    {
        return \is_string($value) && 1 === \preg_match('/^[A-Z]{3}$/', $value);
    }
}
