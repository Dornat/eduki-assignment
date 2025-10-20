<?php
declare(strict_types=1);

namespace LMP\Vouchers\Tests\Functional\Context;

use PHPUnit\Framework\Assert as AssertBase;

class Assert extends AssertBase
{
    public static function assertBetweenValues($expected, $from, $to): void
    {
        static::assertThat(
            $expected,
            new BetweenValues($from, $to),
        );
    }
}
