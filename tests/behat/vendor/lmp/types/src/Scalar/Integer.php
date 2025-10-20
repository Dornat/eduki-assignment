<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

use \TypeError;
use LMP\Types\Type;

class Integer extends Type
{
    public function __construct($value)
    {
        parent::__construct($value);
        $this->value = (int)$value;
    }

    public function __toString(): string
    {
        return (string)$this->value;
    }

    /**
     * @throws TypeError
     */
    public static function fromString(string $value): static
    {
        if (!\is_numeric($value)) {
            throw new TypeError("$value is not a numeric string.");
        }

        return new static((int)$value);
    }

    public static function isValid($value): bool
    {
        if (\is_int($value)) {
            return true;
        }

        if (\is_float($value)) {
            return false;
        }

        if (\is_string($value)) {
            return \is_numeric($value) && 1 === \preg_match('/^[-|+]?[\\d]+$/', $value);
        }

        return false;
    }

    public function toInt(): int
    {
        return $this->value;
    }
}
