<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional;

use LMP\Types\Scalar\HTMLStrippedString;
use PHPUnit\Framework\TestCase;

class HTMLStrippedStringTest extends TestCase
{
    public function testOperations()
    {
        static::assertEquals('Hello!', new HTMLStrippedString('<p>Hello!</p>'));
    }
}
