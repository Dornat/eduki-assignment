<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Fixtures;

use LMP\Types\Composite\IntegerEnum;

/**
 * @method static Numbers ZERO()
 * @method static Numbers ONE()
 * @method static Numbers TWO()
 * @method static Numbers THREE()
 * @method static Numbers FOUR()
 */
class Numbers extends IntegerEnum
{
    public const ZERO = 0;

    public const ONE = 1;

    public const TWO = 2;

    public const THREE = 3;

    public const FOUR = 4;
}
