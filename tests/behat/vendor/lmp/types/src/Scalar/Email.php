<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

use LMP\Types\Composite\StringEnum;

class Email extends BaseString
{
    public static function isValid($value): bool
    {
        return (\is_string($value) || $value instanceof BaseString || $value instanceof StringEnum) && 1 === \substr_count((string)$value, '@') && 1 === \preg_match('/^[\pL\pN\pP\pS\p{Cc}\p{Cf}]+@[\pL\pN\pP\pS\p{Cc}\p{Cf}]+$/i', (string)$value);
    }
}
