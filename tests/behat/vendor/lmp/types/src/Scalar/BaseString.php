<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

use LMP\Types\{Type, TypeInterface};

class BaseString extends Type
{
    public function __construct($value)
    {
        if ($value instanceof TypeInterface) {
            $value = (string)$value;
        }
        parent::__construct($value);
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public static function from($value): static
    {
        return parent::from((string)$value);
    }

    public static function isValid($value): bool
    {
        return \is_string($value);
    }

    public function toString(): string
    {
        return $this->value;
    }
}
