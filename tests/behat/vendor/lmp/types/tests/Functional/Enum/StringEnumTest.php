<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Enum;

use \stdClass;
use \TypeError;
use LMP\Types\Composite\StringEnum;
use LMP\Types\Tests\Functional\Fixtures\Vehicle;
use PHPUnit\Framework\TestCase;

class StringEnumTest extends TestCase
{
    public function testNotValidAvailableValues()
    {
        static::expectException(TypeError::class);
        new class(1) extends StringEnum {
            public const VALUE_1 = 1;
        };
    }

    public function testEmptyAvailableValues()
    {
        static::expectException(TypeError::class);
        new class('test') extends StringEnum {
        };
    }

    public function testNotAvailableValue()
    {
        static::expectException(TypeError::class);
        new class('VALUE_2') extends StringEnum {
            public const VALUE_1 = 'VALUE_1';
        };
    }

    /**
     * @dataProvider generateInvalidStringEnumValues
     */
    public function testNotValidValue($value)
    {
        static::expectException(TypeError::class);
        new class($value) extends StringEnum {
            public const VALUE_1 = 'VALUE_1';
        };
    }

    public function testCastToString()
    {
        $instance = new class('VALUE_2') extends StringEnum {
            public const VALUE_1 = 'VALUE_1';

            public const VALUE_2 = 'VALUE_2';
        };
        static::assertSame('VALUE_2', (string)$instance);
        static::assertSame('VALUE_2', $instance->getValue());
    }

    public function testFromValueCreation()
    {
        $instance = new class('VALUE_2') extends StringEnum {
            public const VALUE_1 = 'VALUE_1';

            public const VALUE_2 = 'VALUE_2';
        };
        static::assertSame('VALUE_2', (string)$instance::from('VALUE_2'));
        static::assertSame('VALUE_1', (string)$instance::from('VALUE_2')::from('VALUE_1'));
    }

    public function testFromConstantCreation()
    {
        static::assertSame('bus', (string)Vehicle::bus());
        static::assertSame('car', (string)Vehicle::car());
    }

    public function testComparison()
    {
        static::assertEquals(Vehicle::bus(), Vehicle::bus);
        static::assertTrue(Vehicle::bus() === Vehicle::bus());
        static::assertTrue(Vehicle::from('bus') === Vehicle::from('bus'));
        static::assertTrue(Vehicle::fromString('bus') === Vehicle::fromString('bus'));
        static::assertTrue(\spl_object_id(Vehicle::bus()) === \spl_object_id(Vehicle::bus()));
        static::assertTrue(\spl_object_id(Vehicle::from('bus')) === \spl_object_id(Vehicle::from('bus')));
        static::assertTrue(\spl_object_id(Vehicle::fromString('bus')) === \spl_object_id(Vehicle::fromString('bus')));
    }

    public function generateInvalidStringEnumValues()
    {
        yield [1];
        yield [true];
        yield [false];
        yield [\fopen('php://stdout', 'r')];
        yield [new stdClass()];
        yield [1.1];
        yield [''];
    }
}
