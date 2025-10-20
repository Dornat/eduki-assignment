<?php
declare(strict_types=1);

namespace LMP\Types\Composite;

use \BadMethodCallException;
use \ReflectionClass;
use \TypeError;
use LMP\Types\{Decorated\DecoratedType, TypeInterface};

abstract class Enum extends DecoratedType
{
    /**
     * @var TypeInterface[]
     */
    protected static array $instances = [];

    protected static array $cache = [];

    /**
     * @throws BadMethodCallException
     */
    public static function __callStatic($name, $arguments)
    {
        if (null === $value = @\constant("static::$name")) {
            throw new BadMethodCallException("No static method or enum constant '$name' in class " . static::class);
        }

        if (!isset(static::$instances[static::class][$value])) {
            static::$instances[static::class][$value] = new static($value);
        }

        return static::$instances[static::class][$value];
    }

    public static function from($value): static
    {
        if (!isset(static::$instances[static::class][$value])) {
            static::$instances[static::class][$value] = new static($value);
        }

        return static::$instances[static::class][$value];
    }

    public static function fromString(string $value): static
    {
        if (!isset(static::$instances[static::class][$value])) {
            static::$instances[static::class][$value] = new static($value);
        }

        return static::$instances[static::class][$value];
    }

    public static function isValid($value): bool
    {
        if (!isset(static::$cache[static::class])) {
            static::initialize();
        }

        return \in_array($value, static::$cache[static::class], false);
    }

    public static function getValidValues(): array
    {
        if (!isset(static::$cache[static::class])) {
            static::initialize();
        }

        return static::$cache[static::class];
    }

    /**
     * @throws TypeError
     */
    protected static function initialize(): void
    {
        $reflection = new ReflectionClass(static::class);
        $availableValues = [];

        foreach ($reflection->getConstants() as $constantValue) {
            $availableValues[] = $constantValue;
        }

        if (empty($availableValues)) {
            throw new TypeError('This enum is empty and cannot be used.');
        }
        static::$cache[static::class] = $availableValues;
    }
}
