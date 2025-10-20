<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use \stdClass;
use LMP\Types\Scalar\Integer;
use PHPUnit\Framework\TestCase;

class IntegerTest extends TestCase
{
    protected string $className = Integer::class;

    /**
     * @dataProvider getValidValues
     */
    public function testValidValue($value)
    {
        static::assertTrue($this->className::isValid($value));
    }

    /**
     * @dataProvider getInvalidValues
     */
    public function testInvalidValue($value)
    {
        static::assertFalse($this->className::isValid($value));
    }

    public function testOperations()
    {
        $left = new $this->className(10);
        $right = new $this->className(5);
        $float = 2.5;
        $another = new $this->className(10);

        static::assertEquals(10, (int)$left);
        static::assertEquals(5, (int)$right);
        static::assertEquals(10, (int)$another);
        $another = new $this->className(10);

        static::assertTrue(10 == \max(5, $left));
        static::assertTrue(5 == \min(5, $left));

        static::assertTrue(10 == \round((int)$left));

        static::assertTrue($left > $right);
        static::assertEquals(7.5, $left - $float);
        static::assertEquals(12.5, $left + $float);
        static::assertEquals(25.0, $left * $float);
        static::assertEquals(4.0, $left / $float);
        static::assertEquals(10 ** 2.5, $left ** $float);
        static::assertTrue($another > $right);

        static::assertTrue(10 == $left);
        static::assertTrue(5 == $right);
        static::assertTrue($left == $another);

        static::assertTrue('10' == $left);
        static::assertTrue('5' == $right);

        static::assertTrue(15 == $left + $right);
        static::assertInstanceOf(Integer::class, $left + $right);
        static::assertTrue(5 == $left - $right);
        static::assertTrue(50 == $left * $right);
        static::assertTrue(2 == $left / $right);
        static::assertTrue(10 ** 5 == $left ** $right);

        static::assertTrue(9 == --$left);
        static::assertTrue(9 == $left);
        static::assertTrue(10 == ++$left);
        static::assertTrue(10 == $left);

        static::assertTrue(15 == $left + 5);
        static::assertTrue(5 == $left - 5);
        static::assertTrue(50 == $left * 5);
        static::assertTrue(2 == $left / 5);
        static::assertTrue(10 ** 5 == $left ** 5);

        $a = 0;

        for ($i = 0; $i < $another; ++$i) {
            ++$a;
        }
        static::assertSame(10, $a);

        switch ($left) {
            case 1:
                $b = 1;
                break;
            case 10:
                $b = 10;
                break;
            default:
                $b = 0;
                break;
        }
        static::assertSame(10, $b);

        $s = fn (&$val) => ++$val;
        static::assertTrue(11 == $s($left));
        static::assertInstanceOf($this->className, ++$left);
        static::assertInstanceOf($this->className, --$left);
        static::assertTrue(11 == $left);
        static::assertEquals('111', $left . 1);
    }

    public function getValidValues(): iterable
    {
        yield ['1'];
        yield [1];
        yield [10];
        yield [-10];
        yield ['-10'];
        yield ['+10'];
    }

    public function getInvalidValues(): iterable
    {
        yield [true];
        yield [new stdClass()];
        yield [[]];
        yield [1.1];
    }
}
