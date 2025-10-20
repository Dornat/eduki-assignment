<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional;

use LMP\Types\Scalar\NotEmptyString;
use PHPUnit\Framework\TestCase;

class NotEmptyStringTest extends TestCase
{
    public function testOperations()
    {
        $left = new NotEmptyString('Hot ');
        $right = new NotEmptyString('beans');

        static::assertEquals('Hot beans', $left . $right);
    }
}
