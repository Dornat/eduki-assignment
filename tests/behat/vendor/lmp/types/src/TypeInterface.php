<?php
declare(strict_types=1);

namespace LMP\Types;

use \JsonSerializable;
use \TypeError;

interface TypeInterface extends JsonSerializable
{
    public function getValue();

    public static function isValid($value): bool;

    public static function from($value): static;

    /**
     * @throws TypeError
     */
    public static function fromString(string $value): static;
}
