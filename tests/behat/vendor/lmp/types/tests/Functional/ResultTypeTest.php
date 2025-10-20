<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional;

use LMP\Types\Scalar\{BaseFloat, Natural, PositiveFloat};
use PHPUnit\Framework\TestCase;

class ResultTypeTest extends TestCase
{
    public function testNumbersResultType()
    {
        $left = new Natural(1);
        $right = new PositiveFloat(2.1);

        static::assertInstanceOf(PositiveFloat::class, $left * $right);
        static::assertInstanceOf(PositiveFloat::class, $left + $right);
        static::assertInstanceOf(PositiveFloat::class, $right - $left);
        static::assertInstanceOf(BaseFloat::class, --$right);
        static::assertTrue(0 === --$left);
        static::assertTrue(-1.1 === $left - $right);
    }
}
