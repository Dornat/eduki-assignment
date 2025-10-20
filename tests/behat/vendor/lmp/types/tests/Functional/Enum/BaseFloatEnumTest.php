<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Enum;

use \stdClass;
use \TypeError;
use LMP\Types\Composite\BaseFloatEnum;
use LMP\Types\Tests\Functional\Fixtures\FloatNumbers;
use PHPUnit\Framework\TestCase;

class BaseFloatEnumTest extends TestCase
{
    public function testNotValidAvailableValues()
    {
        static::expectException(TypeError::class);
        new class('test') extends BaseFloatEnum {
            public const VALUE_1 = 'test';
        };
    }

    public function testEmptyAvailableValues()
    {
        static::expectException(TypeError::class);
        new class(1.5) extends BaseFloatEnum {
        };
    }

    public function testNotAvailableValue()
    {
        static::expectException(TypeError::class);
        new class(3.5) extends BaseFloatEnum {
            public const VALUE_1 = 3.6;
        };
    }

    /**
     * @dataProvider generateInvalidStringEnumValues
     */
    public function testNotValidValue($value)
    {
        static::expectException(TypeError::class);
        new class($value) extends BaseFloatEnum {
            public const VALUE_1 = 'VALUE_1';
        };
    }

    public function testCastToFloat()
    {
        static::assertSame(1.5, (new class(1.5) extends BaseFloatEnum {
            public const VALUE_1 = 1.5;

            public const VALUE_2 = 2.0;
        })->toFloat());
    }

    public function testFloatComparison()
    {
        static::assertTrue(FloatNumbers::ONE_AND_HALF == FloatNumbers::ONE_AND_HALF());
        static::assertTrue(FloatNumbers::ONE_AND_HALF() == FloatNumbers::ONE_AND_HALF());
        static::assertTrue(FloatNumbers::from(3.0) === FloatNumbers::from(3.0));
        static::assertTrue(FloatNumbers::fromString('1.5') === FloatNumbers::from(1.5));
        static::assertTrue(\spl_object_id(FloatNumbers::THREE()) === \spl_object_id(FloatNumbers::THREE()));
        static::assertTrue(\spl_object_id(FloatNumbers::from(1.5)) === \spl_object_id(FloatNumbers::from(1.5)));
        static::assertTrue(\spl_object_id(FloatNumbers::from(2.5)) === \spl_object_id(FloatNumbers::fromString('2.5')));
    }

    public function generateInvalidStringEnumValues()
    {
        yield ['1'];
        yield [true];
        yield [false];
        yield [\fopen('php://stdout', 'r')];
        yield [new stdClass()];
        yield [''];
    }

    public function testOperations()
    {
        $a = new FloatNumbers(1.5);

        static::assertEquals(1.5, (float)$a);
        static::assertTrue($a > 0);
        static::assertTrue(10 == \round((float)$a + 8.5));
        static::assertTrue(-1.5 == $a - 3);
    }
}
