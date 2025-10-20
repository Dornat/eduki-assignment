<?php
declare(strict_types=1);

namespace LMP\Result;

final class Ok extends Result
{
    /**
     * @var mixed
     */
    private $value;

    public function __construct($value)
    {
        $this->value = $value;
    }

    public function getValue()
    {
        return $this->value;
    }
}
