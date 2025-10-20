<?php
declare(strict_types=1);

namespace LMP\Types\Tests\Functional;

use LMP\Types\{Composite\StringEnum, Scalar\Integer, Scalar\Natural, Scalar\PositiveInteger};
use PHPUnit\Framework\TestCase;

class JsonTest extends TestCase
{
    public function cases()
    {
        $enum1 = new class('VALUE_2') extends StringEnum {
            public const VALUE_1 = 'VALUE_1';

            public const VALUE_2 = 'VALUE_2';
        };

        return [
            ['[1,[2],3]', [new Natural(1), [new Integer(2)], new PositiveInteger(3)]],
            ['["VALUE_2"]', [$enum1]],
        ];
    }

    /**
     * @dataProvider cases
     */
    public function testSerialization(string $expected, $data): void
    {
        self::assertEquals($expected, \json_encode($data));
    }
}
