<?php
declare(strict_types=1);

namespace LMP\Types\Composer;

/**
 * @deprecated This class is not used anymore and will be removed in version 7.0.0
 */
class ClassLoader
{
    protected $previous;

    public function __construct(callable $previous)
    {
        $this->previous = $previous;
    }

    public function __invoke(string $className): bool
    {
        $previous = $this->previous;

        if (!$previous($className)) {
            return false;
        }

        return true;
    }

    public function register(): bool
    {
        return true;
    }
}
