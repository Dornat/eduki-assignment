<?php
declare(strict_types=1);

namespace LMP\CommonApiTests;

use Behat\Behat\Context\Context;

class PlaceholderContext implements Context
{
    protected static array $placeHolders = [];

    /**
     * @return array<string, mixed>
     */
    public static function getPlaceholders(): array
    {
        return static::$placeHolders;
    }

    public static function setPlaceHolder(string $key, $value): void
    {
        static::$placeHolders[$key] = $value;
    }

    /**
     * Cleanup placeholders for every suite.
     *
     * @BeforeSuite
     */
    public static function initPlaceholders(): void
    {
        static::$placeHolders = [];
    }
}
