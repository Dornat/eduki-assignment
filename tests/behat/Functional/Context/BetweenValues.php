<?php
declare(strict_types=1);

namespace LMP\Vouchers\Tests\Functional\Context;

use PHPUnit\Framework\Constraint\Constraint;

class BetweenValues extends Constraint
{
    public function __construct(protected mixed $from, protected mixed $to)
    {
    }

    public function toString(): string
    {
        return "is between {$this->from} and {$this->to}";
    }

    protected function matches($other): bool
    {
        return $other >= $this->from && $other <= $this->to;
    }
}
