<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\Scalar\IP;
use PHPUnit\Framework\TestCase;

class IPTest extends TestCase
{
    public function testIsValid()
    {
        static::assertTrue(IP::isValid('127.0.0.1'));
        static::assertTrue(IP::isValid('2001:0db8:85a3:0000:0000:8a2e:0370:7334'));
        static::assertFalse(IP::isValid('invalid'));
        static::assertFalse(IP::isValid('10.132.17.256'));
    }
}
