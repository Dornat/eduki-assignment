<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Decorated;

use LMP\Types\Decorated\DecoratedType;
use LMP\Types\Tests\Functional\Fixtures\DecoratedClass;
use PHPUnit\Framework\TestCase;

class DecoratedTest extends TestCase
{
    public function testCallStatic(): void
    {
        $instance = new class('string') extends DecoratedType {
            protected static string $decoratedType = DecoratedClass::class;
        };
        $this->assertEquals('string', $instance::staticFunction('string'));
    }
}
