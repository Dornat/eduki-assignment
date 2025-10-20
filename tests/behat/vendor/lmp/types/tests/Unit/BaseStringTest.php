<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\Scalar\{BaseFloat, BaseString};
use PHPUnit\Framework\TestCase;

class BaseStringTest extends TestCase
{
    /**
     * @dataProvider getTestValues
     */
    public function testToString($value): void
    {
        $inst = new BaseString($value);

        $this->assertIsString((string)$inst);
        $this->assertIsString($inst->toString());
        $this->assertEquals("$value me", "$inst me");
    }

    /**
     * @dataProvider getDifferentTypesValues
     */
    public function testFrom($value): void
    {
        $inst = BaseString::from($value);

        $this->assertIsString((string)$inst);
        $this->assertIsString($inst->toString());
        $this->assertEquals("$value me", "$inst me");
    }

    public function getTestValues(): iterable
    {
        yield ['test'];
        yield [new BaseFloat(1.2)];
    }

    public function getDifferentTypesValues(): iterable
    {
        yield [1.2];
        yield [new BaseFloat(2)];
        yield ['test'];
        yield [true];
    }
}
