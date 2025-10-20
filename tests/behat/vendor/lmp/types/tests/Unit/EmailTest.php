<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\Scalar\Email;
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function testIsValid()
    {
        static::assertTrue(Email::isValid('test@mail.com'));
        static::assertTrue(Email::isValid('___jazz-g@web.de'));
        static::assertTrue(Email::isValid('.test-mail.@mail.com'));
        static::assertTrue(Email::isValid('+-.mail@12.com'));
        static::assertTrue(Email::isValid('m@mail.com'));
        static::assertFalse(Email::isValid('test-mail.com'));
    }
}
