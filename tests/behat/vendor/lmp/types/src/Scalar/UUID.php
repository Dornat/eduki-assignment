<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class UUID extends NotEmptyString
{
    public static function isValid($value): bool
    {
        return parent::isValid($value) && 1 === \preg_match('/^[0-9A-F]{8}-[0-9A-F]{4}-4[0-9A-F]{3}-[89AB][0-9A-F]{3}-[0-9A-F]{12}$/i', $value);
    }
}
