<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

use \TypeError;
use LMP\Types\Type;

class BaseFloat extends Type
{
    public function __toString(): string
    {
        return (string)$this->value;
    }

    /**
     * @throws TypeError
     */
    public static function fromString(string $value): static
    {
        if (!static::isValid($value)) {
            throw new TypeError("$value is not a numeric string.");
        }

        return new static((float)$value);
    }

    public static function isValid($value): bool
    {
        if (\is_float($value)) {
            return true;
        }

        if (\is_int($value)) {
            return true;
        }

        if (\is_string($value)) {
            if (!\is_numeric($value)) {
                return false;
            }
            $matches = \preg_match('/^[-|+]?(?:\d+|\d*\.\d+)$/', $value);

            return \is_int($matches) && $matches > 0;
        }

        return false;
    }

    public function toFloat(): float
    {
        return $this->value;
    }

    public function toInt(): int
    {
        return (int)$this->value;
    }
}
