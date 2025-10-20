<?php
declare(strict_types=1);

namespace LMP\CommonApiTests\Tests\Unit;

use LMP\CommonApiTests\PlaceholderTrait;
use PHPUnit\Framework\TestCase;

class PlaceholderTraitTest extends TestCase
{
    public function stringValues(): array
    {
        return [
            ['null', null],
            ['true', true],
            ['false', false],
            ['"quoted string"', 'quoted string'],
            ['743', 743],
            ['743.45', 743.45],
            ['{"sample": "JSON"}', ['sample' => 'JSON']],
            ['just a string', 'just a string'],
        ];
    }

    /**
     * @dataProvider stringValues
     */
    public function testStringValueParsing(string $value, $expected): void
    {
        $traitConsumer = new class {
            use PlaceholderTrait;

            public function __invoke($value)
            {
                return $this->parseValueString($value);
            }
        };

        self::assertSame($expected, $traitConsumer($value));
    }
}
