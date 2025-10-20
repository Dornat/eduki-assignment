<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Fixtures;

use LMP\Types\Composite\BaseFloatEnum;

/**
 * @method static Numbers ONE_AND_HALF()
 * @method static Numbers TWO_AND_HALF()
 * @method static Numbers THREE()
 */
class FloatNumbers extends BaseFloatEnum
{
    public const ONE_AND_HALF = 1.5;

    public const TWO_AND_HALF = 2.5;

    public const THREE = 3.0;
}
