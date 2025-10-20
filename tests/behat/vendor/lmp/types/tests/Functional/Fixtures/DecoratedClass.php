<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Fixtures;

use LMP\Types\{Decorated\DecoratedType, Scalar\NotEmptyString};

class DecoratedClass extends DecoratedType
{
    protected static string $decoratedType = NotEmptyString::class;

    protected static $variable;

    public static function staticFunction($arg)
    {
        return $arg;
    }
}
