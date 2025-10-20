<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional;

use \TypeError;
use LMP\Types\Scalar\Integer;
use PHPUnit\Framework\TestCase;

class IntegerTest extends TestCase
{
    public function testNotNumericString()
    {
        static::expectException(TypeError::class);
        Integer::fromString('abcd');
    }

    public function testInvalidString()
    {
        static::expectException(TypeError::class);
        Integer::fromString(20);
    }

    public function testValue()
    {
        static::assertSame(125, Integer::fromString('125')->toInt());
    }
}
