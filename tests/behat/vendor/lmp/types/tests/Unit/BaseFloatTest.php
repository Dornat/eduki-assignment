<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use \stdClass;
use LMP\Types\Scalar\BaseFloat;
use PHPUnit\Framework\TestCase;

class BaseFloatTest extends TestCase
{
    protected string $className = BaseFloat::class;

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

    /**
     * @dataProvider getValidValues
     */
    public function testToString($value)
    {
        $float = new $this->className($value);

        static::assertIsString($float->__toString());
        static::assertEquals('test' . $value, 'test' . $float);
        static::assertEquals("some $value", "some $float");
        static::assertEquals((string)$value, (string)$float);
    }

    public function testFloatOperations()
    {
        $left = new $this->className(2.5);
        $right = new $this->className(3.1);
        $another = new $this->className(10.5);

        static::assertEquals(2.5, (float)$left);
        static::assertEquals(3.1, (float)$right);
        static::assertEquals(10.5, (float)$another);

        $another = new $this->className(10.2);
        static::assertTrue(5 == \max(5, $left));
        static::assertTrue(2.5 == \min(5, $left));
        static::assertTrue(3 == \round((float)$left));
        static::assertTrue($left < $right);

        $float = 3.0;

        static::assertEquals(0.1, \round($right->getValue() - $float, 1));
        static::assertEquals(0.6, \round($right->getValue() - $left->getValue(), 1));
        static::assertEquals(5.5, \round($left->getValue() + $float, 1));

        static::assertTrue(0.1 == \round((float)($right - $float), 1));
        static::assertTrue(0.6 == \round((float)($right - $left), 1));
        static::assertTrue(5.5 == \round((float)($left + $float), 1));

        static::assertTrue(2.5 ** 3.1 == $left ** $right);
        static::assertTrue(2.5 ** 3.0 == $left->getValue() ** $float);
        static::assertTrue($another > $right);

        static::assertTrue(2.5 == $left);
        static::assertTrue($left != $another);

        static::assertTrue('2.5' == $left);
        static::assertTrue('3.1' == $right);

        static::assertTrue(5.6 == $left + $right);
        static::assertInstanceOf(BaseFloat::class, $left + $right);

        static::assertTrue(7.75 == $left * $right);
        static::assertTrue(2.5 / 3.1 == $left / $right);
        static::assertTrue(2.5 ** 3.1 == $left ** $right);

        static::assertTrue(1.5 == --$left);
        static::assertTrue(1.5 == $left);
        static::assertTrue(2.5 == ++$left);
        static::assertTrue(2.5 == $left);

        static::assertTrue(7.5 == $left + 5);
        static::assertTrue(-2.5 == $left - 5);
        static::assertTrue(12.5 == $left * 5);
        static::assertTrue(0.5 == $left / 5);
        static::assertTrue(2.5 ** 5 == $left ** 5);

        $a = 0;

        for ($i = 0; $i < $another; ++$i) {
            ++$a;
        }
        static::assertSame(10, $a);

        switch ($left) {
            case 2.5:
                $b = 1;
                break;
            case 2:
                $b = 10;
                break;
            default:
                $b = 0;
                break;
        }
        static::assertSame(1, $b);

        $s = fn (&$val) => ++$val;
        static::assertTrue(3.5 == $s($left));
        static::assertInstanceOf($this->className, ++$left);
        static::assertInstanceOf($this->className, --$left);
        static::assertTrue(3.5 == $left);
        static::assertEquals('3.51', $left . 1);
    }

    /**
     * @dataProvider getValidValues
     */
    public function testToInt($value): void
    {
        $float = new $this->className($value);

        static::assertEquals((int)$value, (int)$float);
        static::assertEquals((int)$value, $float->toInt());
    }

    public function getValidValues(): iterable
    {
        yield ['2.5'];
        yield [2.5];
        yield [-2.5];
        yield ['-2.5'];
        yield ['+2.5'];
        yield [3];
    }

    public function getInvalidValues(): iterable
    {
        yield [true];
        yield [new stdClass()];
        yield [[]];
    }
}
