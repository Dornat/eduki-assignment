<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\Scalar\Natural;

class NaturalTest extends IntegerTest
{
    protected string $className = Natural::class;

    public function getValidValues(): iterable
    {
        yield ['1'];
        yield [1];
        yield [10];
    }

    public function getInvalidValues(): iterable
    {
        yield from parent::getInvalidValues();
        yield [-10];
        yield [0];
        yield [1.1];
    }

    public function testDecrement()
    {
        $natural = new Natural(1);
        static::assertSame(0, --$natural);
        static::assertSame(-1, --$natural);
    }
}
