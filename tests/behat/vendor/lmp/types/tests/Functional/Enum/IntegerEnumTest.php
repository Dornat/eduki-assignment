<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Enum;

use \stdClass;
use \TypeError;
use LMP\Types\Composite\IntegerEnum;
use LMP\Types\Tests\Functional\Fixtures\Numbers;
use PHPUnit\Framework\TestCase;

class IntegerEnumTest extends TestCase
{
    public function testNotValidAvailableValues()
    {
        static::expectException(TypeError::class);
        new class('test') extends IntegerEnum {
            public const VALUE_1 = 'test';
        };
    }

    public function testEmptyAvailableValues()
    {
        static::expectException(TypeError::class);
        new class(1) extends IntegerEnum {
        };
    }

    public function testNotAvailableValue()
    {
        static::expectException(TypeError::class);
        new class(2) extends IntegerEnum {
            public const VALUE_1 = 1;
        };
    }

    /**
     * @dataProvider generateInvalidStringEnumValues
     */
    public function testNotValidValue($value)
    {
        static::expectException(TypeError::class);
        new class($value) extends IntegerEnum {
            public const VALUE_1 = 'VALUE_1';
        };
    }

    public function testCastToInt()
    {
        static::assertSame(1, (new class(1) extends IntegerEnum {
            public const VALUE_1 = 1;

            public const VALUE_2 = 2;
        })->toInt());
    }

    public function testIntegerComparison()
    {
        static::assertTrue(Numbers::ONE == Numbers::ONE());
        static::assertTrue(Numbers::TWO() === Numbers::TWO());
        static::assertTrue(Numbers::from(2) === Numbers::from(2));
        static::assertTrue(Numbers::fromString('2') === Numbers::from(2));
        static::assertTrue(\spl_object_id(Numbers::THREE()) === \spl_object_id(Numbers::THREE()));
        static::assertTrue(\spl_object_id(Numbers::from(3)) === \spl_object_id(Numbers::from(3)));
        static::assertTrue(\spl_object_id(Numbers::from(3)) === \spl_object_id(Numbers::fromString('3')));
    }

    public function generateInvalidStringEnumValues()
    {
        yield ['1'];
        yield [true];
        yield [false];
        yield [\fopen('php://stdout', 'r')];
        yield [new stdClass()];
        yield [1.1];
        yield [''];
    }

    public function testOperations()
    {
        $a = new Numbers(1);

        static::assertEquals(1, (int)$a);
        static::assertTrue($a > 0);
        static::assertTrue(10 == $a + 9);
        static::assertTrue(-2 == $a - 3);
    }
}
