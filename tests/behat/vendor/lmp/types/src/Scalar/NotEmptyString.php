<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class NotEmptyString extends BaseString
{
    public static function isValid($value): bool
    {
        return parent::isValid($value) && '' !== \preg_replace('/[\p{C}\p{Z} ]/', '', $value);
    }
}
