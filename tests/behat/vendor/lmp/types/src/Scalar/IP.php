<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class IP extends NotEmptyString
{
    public static function isValid($value): bool
    {
        return parent::isValid($value) && false !== \filter_var($value, \FILTER_VALIDATE_IP);
    }
}
