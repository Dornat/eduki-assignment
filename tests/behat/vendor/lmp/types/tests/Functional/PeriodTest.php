<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional;

use LMP\Types\Scalar\Period;
use PHPUnit\Framework\TestCase;

class PeriodTest extends TestCase
{
    public function testConversion()
    {
        /** @var Period $period */
        $period = Period::fromString('99y 11M 3w 6d 23h 59m 59s 999ms 999μs 999ns');

        static::assertSame(99, $period->getYears());
        static::assertSame(99, $period->toYears());
        static::assertSame(1199, $period->toMonths());
        static::assertSame(11, $period->getMonths());
        static::assertSame(4799, $period->toWeeks());
        static::assertSame(3, $period->getWeeks());
        static::assertSame(33599, $period->toDays());
        static::assertSame(6, $period->getDays());
        static::assertSame(806399, $period->toHours());
        static::assertSame(23, $period->getHours());
        static::assertSame(48383999, $period->toMinutes());
        static::assertSame(59, $period->getMinutes());
        static::assertSame(2903039999, $period->toSeconds());
        static::assertSame(59, $period->getSeconds());
        static::assertSame(2903039999999, $period->toMilliseconds());
        static::assertSame(999, $period->getMilliseconds());
        static::assertSame(2903039999999999, $period->toMicroSeconds());
        static::assertSame(999, $period->getMicroSeconds());
        static::assertSame(2903039999999999999, $period->toNanoSeconds());
        static::assertSame(999, $period->getNanoSeconds());
        static::assertSame('99 years 11 months 27 days 23 hours 59 minutes 59 seconds 999999 microseconds', $period->toDateInterval()->format('%y years %m months %d days %h hours %i minutes %s seconds %f microseconds'));
    }
}
