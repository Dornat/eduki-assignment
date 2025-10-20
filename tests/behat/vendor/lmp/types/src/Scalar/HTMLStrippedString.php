<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

class HTMLStrippedString extends NotEmptyString
{
    public function __toString(): string
    {
        return \strip_tags($this->value);
    }

    public static function isValid($value): bool
    {
        return parent::isValid(\strip_tags($value));
    }
}
