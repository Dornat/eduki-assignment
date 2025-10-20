<?php
declare(strict_types=1);

namespace LMP\CommonApiTests;

use Behat\Gherkin\Node\TableNode;
use LMP\Json\Json;
use LMP\Types\Scalar\NotEmptyString;

trait PlaceholderTrait
{
    /**
     * @BeforeScenario
     */
    public static function clearPlaceholders(): void
    {
        PlaceholderContext::initPlaceholders();
    }

    protected function setPlaceHolder(string $key, $value): void
    {
        PlaceholderContext::setPlaceHolder($key, (string)$value);
    }

    protected function replacePlaceHolder(string $string): string
    {
        foreach (PlaceholderContext::getPlaceholders() as $key => $val) {
            $string = \str_replace($key, (string)$val, $string);
        }

        return $string;
    }

    protected function parseTableNode(TableNode $payload): array
    {
        $data = [];

        foreach ($payload->getRowsHash() as $key => $value) {
            $data[$key] = $this->parseValueString($this->replacePlaceHolder($value));
        }

        return $data;
    }

    protected function parseValueString(string $value)
    {
        switch (true) {
            case 1 === \preg_match('/^"(.+)"$/', $value, $matches):
                return $matches[1];
            case 1 === \preg_match('/^(\\d+)$/', $value, $matches):
                return (int)$matches[1];
            case 1 === \preg_match('/^([\\d+| ,.]+)$/', $value, $matches):
                return (float)$matches[1];
            case 'null' === $value:
                return null;
            case 'false' === $value:
                return false;
            case 'true' === $value:
                return true;
            case \is_string($value) && '' !== $value && ('{' === $value[0] || '[' === $value[0]):
                return Json::decode(new NotEmptyString($this->replacePlaceHolder($value)))->getValue();
            default:
                return $value;
        }
    }
}
