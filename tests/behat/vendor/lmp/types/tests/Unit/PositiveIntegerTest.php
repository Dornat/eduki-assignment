<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\Scalar\PositiveInteger;

class PositiveIntegerTest extends IntegerTest
{
    protected string $className = PositiveInteger::class;

    public function getValidValues(): iterable
    {
        yield ['1'];
        yield [1];
        yield [10];
        yield [0];
    }

    public function getInvalidValues(): iterable
    {
        yield from parent::getInvalidValues();
        yield [-10];
        yield [1.1];
    }
}
