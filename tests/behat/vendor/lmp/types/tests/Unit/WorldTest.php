<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Unit;

use LMP\Types\Scalar\World;
use PHPUnit\Framework\TestCase;

class WorldTest extends TestCase
{
    public function testIsValid()
    {
        static::assertTrue(World::isValid('de'));
        static::assertFalse(World::isValid('1d'));
        static::assertFalse(World::isValid('1'));
        static::assertFalse(World::isValid('d'));
        static::assertFalse(World::isValid('ук'));
        static::assertFalse(World::isValid('des'));
    }
}
