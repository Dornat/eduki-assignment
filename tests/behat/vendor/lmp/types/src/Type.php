<?php
declare(strict_types=1);

namespace LMP\Types;

use \TypeError;

abstract class Type implements TypeInterface
{
    protected $value;

    /**
     * @throws TypeError
     */
    public function __construct($value)
    {
        if ($value instanceof TypeInterface) {
            $value = $value->getValue();
        }

        if (!static::isValid($value)) {
            $valueType = \gettype($value);

            $stringRepresentation = match ($valueType) {
                'boolean' => 'boolean ' . ($value ? 'true' : 'false'),
                'integer', 'double' => "$valueType $value",
                'string' => '"' . \mb_substr($value, 0, 20) . (\mb_strlen($value) > 20 ? '..."' : '"'),
                'object' => 'object of class \\' . $value::class,
                default => $valueType,
            };

            throw new TypeError("Invalid value ($stringRepresentation) given for " . static::class);
        }
        $this->value = $value;
    }

    public function __add($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left + $right);
    }

    public function __inc()
    {
        $result = $this->value + 1;

        if (static::isValid($result)) {
            $this->value = $result;

            return $this;
        }

        return $result;
    }

    public function __dec()
    {
        $result = $this->value - 1;

        if (static::isValid($result)) {
            $this->value = $result;

            return $this;
        }

        return $result;
    }

    public function __sub($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left - $right);
    }

    public function __mul($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left * $right);
    }

    public function __div($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left / $right);
    }

    public function __pow($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left ** $right);
    }

    public function __mod($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left % $right);
    }

    public function __shiftLeft($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left << $right);
    }

    public function __shiftRight($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left >> $right);
    }

    public function __bitwiseOr($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left | $right);
    }

    public function __bitwiseAnd($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left & $right);
    }

    public function __bitwiseXor($left, $right)
    {
        return static::computeAndReturnInstance($left, $right, static fn ($left, $right) => $left ^ $right);
    }

    public function __bitwiseNot($value)
    {
        if ($value instanceof DecoratedType) {
            $decorated = $value->getDecorated();
            $class = $decorated::class;
            $value = $decorated->getValue();
        } else {
            $class = $value::class;
            $value = $value->getValue();
        }
        $result = ~$value;

        return $class::isValid($result) ? new $class($result) : $result;
    }

    /**
     * @throws TypeError
     */
    public function __cast($type): float|object|array|bool|int|string
    {
        return match ($type) {
            5, 18 => (float)$this->getValue(),
            6 => (string)$this->getValue(),
            4 => (int)$this->getValue(),
            7 => [$this->getValue()],
            8 => (object)$this->getValue(),
            17 => (bool)$this->getValue(),
            default => throw new TypeError('Could not cast ' . static::class),
        };
    }

    public function equals($value): bool
    {
        if ($this instanceof DecoratedType) {
            $left = $this->getDecorated()->getValue();
        } else {
            $left = $this->getValue();
        }

        if ($value instanceof Type) {
            if ($value instanceof DecoratedType) {
                $right = $value->getDecorated()->getValue();
            } else {
                $right = $value->getValue();
            }
        } else {
            $right = $value;
        }

        return $left == $right;
    }

    public function getValue()
    {
        return $this->value;
    }

    public static function from($value): static
    {
        return new static($value);
    }

    /**
     * @throws TypeError
     */
    public static function fromString(string $value): static
    {
        return new static($value);
    }

    public function jsonSerialize(): mixed
    {
        return $this->getValue();
    }

    public static function computeAndReturnInstance($left, $right, callable $computeCallback)
    {
        if ($left instanceof Type) {
            if ($left instanceof DecoratedType) {
                $decorated = $left->getDecorated();
                $leftClass = $decorated::class;
                $left = $decorated->getValue();
            } else {
                $leftClass = $left::class;
                $left = $left->getValue();
            }
        } else {
            if ($right instanceof DecoratedType) {
                $decorated = $right->getDecorated();
                $rightClass = $decorated::class;
                $right = $decorated->getValue();
            } else {
                $rightClass = $right::class;
                $right = $right->getValue();
            }
        }
        $result = $computeCallback($left, $right);

        if (isset($leftClass) && !isset($rightClass)) {
            $resultClass = $leftClass;
        } elseif (!isset($leftClass) && isset($rightClass)) {
            $resultClass = $rightClass;
        } else {
            $validForLeft = $leftClass::isValid($result);
            $validForRight = $rightClass::isValid($result);

            switch (true) {
                case $validForLeft && \is_subclass_of($leftClass, $rightClass):
                    $resultClass = $leftClass;
                    break;
                case $validForRight && \is_subclass_of($rightClass, $leftClass):
                    $resultClass = $rightClass;
                    break;
                case $validForLeft:
                    $resultClass = $leftClass;
                    break;
                case $validForRight:
                    $resultClass = $rightClass;
                    break;
                default:
                    return $result;
            }
        }

        return $resultClass::isValid($result) ? new $resultClass($result) : $result;
    }
}
