<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\{Decorated\DecoratedType, Scalar\Integer, Scalar\PositiveInteger, Type};
use PHPUnit\Framework\TestCase;

class TypeTest extends TestCase
{
    /**
     * @dataProvider getComputeValuesWithExpectedResults
     */
    public function testComputeAndReturnInstance($left, $right, string $expectedType, callable $func, $expectedResult): void
    {
        $result = $func($left, $right);

        $this->assertInstanceOf($expectedType, $result);
        $this->assertEquals($expectedResult, $result->getValue());
    }

    public function testEquals(): void
    {
        $instance = $this->getTypeInstance(5);
        $decoratedInstance = $this->getDecoratedTypeIntegerInstance(5);

        $this->assertTrue($instance->equals(5));
        $this->assertTrue($instance->equals(new Integer(5)));
        $this->assertTrue($instance->equals($this->getDecoratedTypeIntegerInstance(5)));
        $this->assertTrue($decoratedInstance->equals(new Integer(5)));
        $this->assertTrue($decoratedInstance->equals(5));

        $this->assertFalse($instance->equals(6));
        $this->assertFalse($instance->equals(new Integer(6)));
        $this->assertFalse($instance->equals($this->getDecoratedTypeIntegerInstance(6)));
        $this->assertFalse($decoratedInstance->equals(new Integer(6)));
        $this->assertFalse($decoratedInstance->equals(6));
    }

    /**
     * @dataProvider getTypesInstances
     */
    public function testBitwiseNot($instance): void
    {
        $expectedResult = ~$instance->getValue();
        $instance = ~$instance;

        $this->assertSame($expectedResult, $instance->getValue());
    }

    /**
     * @dataProvider getLeftAndRight
     */
    public function testBitwise($left, $right): void
    {
        if ($left instanceof Type) {
            $leftValue = $left->getValue();
        } else {
            $leftValue = $left;
        }

        if ($right instanceof Type) {
            $rightValue = $right->getValue();
        } else {
            $rightValue = $right;
        }

        $expectedXor = $leftValue ^ $rightValue;
        $xor = $left ^ $right;

        $expectedAnd = $leftValue & $rightValue;
        $and = $left & $right;

        $expectedOr = $leftValue | $rightValue;
        $ord = $left | $right;

        $this->assertSame($expectedXor, $xor->getValue());
        $this->assertSame($expectedAnd, $and->getValue());
        $this->assertSame($expectedOr, $ord->getValue());
    }

    /**
     * @dataProvider getLeftAndRight
     */
    public function testMod($left, $right): void
    {
        if ($left instanceof Type) {
            $leftValue = $left->getValue();
        } else {
            $leftValue = $left;
        }

        if ($right instanceof Type) {
            $rightValue = $right->getValue();
        } else {
            $rightValue = $right;
        }

        $expected = $leftValue % $rightValue;
        $result = $left % $right;

        $this->assertSame($expected, $result->getValue());
    }

    /**
     * @dataProvider getLeftAndRight
     */
    public function testShift($left, $right): void
    {
        if ($left instanceof Type) {
            $leftValue = $left->getValue();
        } else {
            $leftValue = $left;
        }

        if ($right instanceof Type) {
            $rightValue = $right->getValue();
        } else {
            $rightValue = $right;
        }

        $expectedLeft = $leftValue << $rightValue;
        $shiftLeft = $left << $right;

        $expectedRight = $leftValue >> $rightValue;
        $shiftRight = $left >> $right;

        $this->assertSame($expectedLeft, $shiftLeft->getValue());
        $this->assertSame($expectedRight, $shiftRight->getValue());
    }

    public function testInc(): void
    {
        $regularInt = new class(5) extends Type {
            public static function isValid($value): bool
            {
                return 5 === $value;
            }
        };

        $type = new class(9) extends Type {
            public static function isValid($value): bool
            {
                return true;
            }
        };

        ++$regularInt;
        ++$type;

        $this->assertInstanceOf(Type::class, $type);
        $this->assertEquals(10, $type->getValue());
        $this->assertSame(6, $regularInt);
    }

    public function getComputeValuesWithExpectedResults(): iterable
    {
        yield [
            $this->getTypeInstance(2),
            $this->getTypeInstance(1),
            Type::class,
            static fn ($left, $right) => $left - $right,
            1,
        ];
        yield [
            $this->getDecoratedTypeIntegerInstance(4),
            $this->getDecoratedTypeIntegerInstance(3),
            Integer::class,
            static fn ($left, $right) => $left - $right,
            1,
        ];
        yield [
            5,
            $this->getDecoratedTypeIntegerInstance(3),
            Integer::class,
            static fn ($left, $right) => $left - $right,
            2,
        ];
        yield [
            $this->getDecoratedTypeIntegerInstance(3),
            1,
            Integer::class,
            static fn ($left, $right) => $left - $right,
            2,
        ];
        yield [
            $this->getDecoratedTypePositiveIntegerInstance(17),
            $this->getTypeInstance(11),
            Type::class,
            static fn ($left, $right) => $left - $right,
            6,
        ];
        yield [
            $this->getTypeInstance(17),
            $this->getDecoratedTypePositiveIntegerInstance(11),
            Type::class,
            static fn ($left, $right) => $left - $right,
            6,
        ];
        yield [
            17,
            $this->getDecoratedTypePositiveIntegerInstance(11),
            Type::class,
            static fn ($left, $right) => $left - $right,
            6,
        ];
    }

    public function getLeftAndRight(): iterable
    {
        yield [$this->getTypeInstance(25), $this->getTypeInstance(10)];
        yield [$this->getTypeInstance(33), $this->getDecoratedTypeIntegerInstance(15)];
        yield [$this->getDecoratedTypeIntegerInstance(47), $this->getTypeInstance(19)];
        yield [$this->getDecoratedTypeIntegerInstance(34), $this->getDecoratedTypeIntegerInstance(22)];
        yield [76, $this->getDecoratedTypeIntegerInstance(39)];
        yield [$this->getDecoratedTypeIntegerInstance(34), 83];
        yield [$this->getTypeInstance(55), 71];
        yield [19, $this->getTypeInstance(84)];
    }

    public function getTypesInstances(): iterable
    {
        yield [$this->getTypeInstance(10)];
        yield [$this->getDecoratedTypeIntegerInstance(20)];
    }

    protected function getTypeInstance($value): Type
    {
        return new class($value) extends Type {
            public static function isValid($value): bool
            {
                return true;
            }
        };
    }

    protected function getDecoratedTypePositiveIntegerInstance($value): DecoratedType
    {
        return new class($value) extends DecoratedType {
            protected static string $decoratedType = PositiveInteger::class;

            public static function isValid($value): bool
            {
                return true;
            }
        };
    }

    protected function getDecoratedTypeIntegerInstance($value): DecoratedType
    {
        return new class($value) extends DecoratedType {
            protected static string $decoratedType = Integer::class;

            public static function isValid($value): bool
            {
                return true;
            }
        };
    }
}
