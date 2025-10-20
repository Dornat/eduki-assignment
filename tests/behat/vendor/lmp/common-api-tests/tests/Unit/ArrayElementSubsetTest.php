<?php
declare(strict_types=1);

namespace LMP\CommonApiTests\Tests\Unit;

use LMP\Types\Scalar\NotEmptyString;
use LMP\{CommonApiTests\ArrayElementsSubset, Json\Json};
use PHPUnit\Framework\TestCase;

class ArrayElementSubsetTest extends TestCase
{
    /**
     * @dataProvider validSubsets
     */
    public function testValidArraySubsets(string $haystack, string $needle): void
    {
        [$haystack, $needle] = [Json::decode(NotEmptyString::fromString($haystack))->getValue(), Json::decode(NotEmptyString::fromString($needle))->getValue()];
        $subset = new ArrayElementsSubset($needle);
        static::assertTrue($subset->evaluate($haystack, '', true));
    }

    /**
     * @dataProvider invalidSubsets
     */
    public function testInvalidArraySubsets(string $haystack, string $needle): void
    {
        [$haystack, $needle] = [Json::decode(NotEmptyString::fromString($haystack))->getValue(), Json::decode(NotEmptyString::fromString($needle))->getValue()];
        $subset = new ArrayElementsSubset($needle);
        static::assertFalse($subset->evaluate($haystack, '', true));
    }

    public function validSubsets(): array
    {
        return [
            ['[{"first": 1}]', '{"first": 1}'],
            ['[{"second": 1}, {"first": 1}]', '{"first": 1}'],
            ['{"id": 1, "title": "wrong", "nested": [{"id": 1, "title": "correct"}]}', '{"id": 1, "title": "correct"}'],
            ['{"data": {"result": [{"id": 1, "title": "wrong", "nested": [{"id": 1, "title": "correct"}]}]}}', '{"id": 1, "title": "correct"}'],
            ['{"data": {"result": [{"id": 1, "title": "wrong", "nested": [{"id": 1, "title": "correct"}]}]}}', '{"title": "correct"}'],
        ];
    }

    public function invalidSubsets(): array
    {
        return [
            ['[{"first": 1}]', '{"first": 2}'],
            ['[{"second": 2}, {"first": 1}]', '{"first": 2}'],
            ['[{"second": 2}, {"first": 1}]', '[{"first": 2}]'],
            ['[{"second": 2}, {"first": 1}]', '[]'],
            ['[{"second": 2}, {"first": 1}]', '{}'],
            ['{"data": {"result": [{"id": 1, "title": "wrong", "nested": [{"id": 1, "title": "correct"}]}]}}', '{"id": 2, "title": "correct"}'],
        ];
    }
}
