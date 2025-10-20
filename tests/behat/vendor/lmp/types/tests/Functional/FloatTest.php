<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional;

use \TypeError;
use LMP\Types\Scalar\BaseFloat;
use PHPUnit\Framework\TestCase;

class FloatTest extends TestCase
{
    public function testNotNumericString()
    {
        static::expectException(TypeError::class);
        BaseFloat::fromString('abcd');
    }

    public function testInvalidString()
    {
        static::expectException(TypeError::class);
        BaseFloat::fromString(12.5);
    }

    public function testValue()
    {
        static::assertSame(12.5, BaseFloat::fromString('12.5')->toFloat());
    }
}
