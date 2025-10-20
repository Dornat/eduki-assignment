<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional\Fixtures;

use LMP\Types\Composite\StringEnum;

/**
 * @method static Vehicle bus()
 * @method static Vehicle car()
 */
class Vehicle extends StringEnum
{
    public const bus = 'bus';

    public const car = 'car';
}
