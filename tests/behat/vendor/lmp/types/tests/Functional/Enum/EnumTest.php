<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Enum;

use \BadMethodCallException;
use LMP\Types\Tests\Functional\Fixtures\{NullableConst, Numbers};
use LMP\Types\{Composite\Enum, Scalar\NotEmptyString};
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function testFrom(): void
    {
        $e = new class('value') extends Enum {
            protected static string $decoratedType = NotEmptyString::class;

            public const VALUE_1 = 'value';
        };

        static::assertSame('value', (string)$e::from('value'));
    }

    public function testFromString(): void
    {
        $e = new class('value') extends Enum {
            protected static string $decoratedType = NotEmptyString::class;

            public const VALUE_1 = 'value';
        };

        static::assertSame('value', (string)$e::fromString('value'));
    }

    public function testGetValidValues(): void
    {
        $instance = new class('value_1') extends Enum {
            protected static string $decoratedType = NotEmptyString::class;

            public const VALUE_1 = 'value_1';

            public const VALUE_2 = 'value_2';
        };

        static::assertSame(['value_1', 'value_2'], $instance::getValidValues());
        static::assertSame([0, 1, 2, 3, 4], Numbers::getValidValues());
    }

    public function testNoStaticException(): void
    {
        $this->expectException(BadMethodCallException::class);
        NullableConst::NULL();
    }
}
