<?php
declare(strict_types=1);

namespace LMP\Types\Decorated;

use LMP\Types\{DecoratedType as DecoratedTypeInterface, Type};

abstract class DecoratedType extends Type implements DecoratedTypeInterface
{
    protected static string $decoratedType;

    public function __construct($value)
    {
        parent::__construct($value);
        $this->value = new static::$decoratedType($value);
    }

    public function __call($name, $arguments)
    {
        return $this->value->{$name}(...$arguments);
    }

    public static function __callStatic($name, $arguments)
    {
        return static::$decoratedType::$name(...$arguments);
    }

    public function getValue()
    {
        return $this->value->getValue();
    }

    public function getDecorated()
    {
        return $this->value;
    }

    public static function isValid($value): bool
    {
        return static::$decoratedType::isValid($value);
    }
}
