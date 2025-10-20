<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use \DateInterval;
use LMP\Types\Scalar\Period;
use PHPUnit\Framework\TestCase;

class PeriodTest extends TestCase
{
    /**
     * @dataProvider getValidValues
     */
    public function testValidValues($value)
    {
        static::assertTrue(Period::isValid($value));
    }

    /**
     * @dataProvider getInvalidValues
     */
    public function testInvalidValues($value)
    {
        static::assertFalse(Period::isValid($value));
    }

    /**
     * @dataProvider getValidValues
     */
    public function testCreateFromString($value): void
    {
        $this->assertEquals($value, (string)(new Period($value)));
    }

    /**
     * @dataProvider dateIntervalProvider
     */
    public function testFromDateInterval(DateInterval $dateInterval, string $expectedString)
    {
        $period = Period::fromDateInterval($dateInterval);

        $this->assertEquals($expectedString, (string)$period);
    }

    public function dateIntervalProvider(): iterable
    {
        yield [new DateInterval('P2M3D'), '2M 3d'];
        yield [new DateInterval('P2Y3M10DT1H10M10S'), '2y 3M 1w 3d 1h 10m 10s'];
        yield [DateInterval::createFromDateString('10001 microseconds'), '10ms 1μs'];
    }

    public function getValidValues(): iterable
    {
        yield ['1h 30s'];
        yield ['1h30s'];
        yield ['99y 11M 3w 6d 23h 59m 59s 999ms 999μs 999ns'];
        yield ['99y11M3w6d23h59m59s999ms999μs999ns'];
        yield ['1y 30s'];
        yield ['6d 59m'];
        yield ['0'];
    }

    public function getInvalidValues(): iterable
    {
        yield ['1h 2m 60s'];
        yield ['1000h 2m 60s'];
        yield ['20s30m1y'];
        yield ['1h 2m 60s'];
        yield ['100y'];
        yield ['one hundred years'];
        yield ['   '];
        yield ['100ms 50ms'];
    }
}
