<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Fixtures;

use LMP\Types\Composite\Enum;

/**
 * @method static NullableConst NULL()
 */
class NullableConst extends Enum
{
    public const NULL = null;
}
