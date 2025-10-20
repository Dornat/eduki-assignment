<?php
declare(strict_types=1);

namespace LMP\CommonApiTests;

use \ArrayObject;
use \Traversable;
use PHPUnit\Framework\Constraint\Constraint;
use SebastianBergmann\Comparator\ComparisonFailure;

class ArrayElementsSubset extends Constraint
{
    protected iterable $needle;

    protected bool $strict;

    public function __construct(iterable $needle, bool $strict = false)
    {
        $this->strict = $strict;
        $this->needle = $needle;
    }

    public function evaluate($other, string $description = '', bool $returnResult = false): ?bool
    {
        $haystack = $this->toArray($other);
        $this->needle = $this->toArray($this->needle);

        if ($this->contains($this->needle, $haystack)) {
            return true;
        }

        if ($returnResult) {
            return false;
        }
        $this->ksortRecursive($this->needle);
        $this->ksortRecursive($haystack);

        $f = new ComparisonFailure(
            $this->needle,
            $other,
            \var_export($this->needle, true),
            \var_export($haystack, true)
        );

        $this->fail($this->needle, $description, $f);
    }

    public function toString(): string
    {
        return 'has the subset ' . $this->exporter()->export($this->needle);
    }

    protected function contains(array $needle, array $haystack): bool
    {
        if (($this->strict && $needle === $haystack) || (!$this->strict && $needle == $haystack)) {
            return true;
        }

        if (empty($needle)) {
            return false;
        }
        $matches = true;

        foreach ($needle as $key => $value) {
            if (isset($haystack[$key]) && (($this->strict && $value === $haystack[$key]) || (!$this->strict && $value == $haystack[$key]))) {
                continue;
            }

            if (\is_array($value) && $this->contains($value, $haystack) || (isset($haystack[$key]) && \is_array($haystack[$key]) && $this->contains($value, $haystack[$key]))) {
                continue;
            }
            $matches = false;
            break;
        }

        if ($matches) {
            return true;
        }

        foreach ($haystack as $value) {
            if (\is_array($value) && $this->contains($needle, $value)) {
                return true;
            }
        }
        $patched = \array_replace_recursive($haystack, $needle);

        if (($this->strict && $haystack === $patched) || (!$this->strict && $haystack == $patched)) {
            return true;
        }

        return false;
    }

    protected function failureDescription($other): string
    {
        return 'an array ' . $this->toString();
    }

    protected function toArray(iterable $other): array
    {
        if (\is_array($other)) {
            return $other;
        }

        if ($other instanceof ArrayObject) {
            return $other->getArrayCopy();
        }

        if ($other instanceof Traversable) {
            return \iterator_to_array($other);
        }

        return (array) $other;
    }

    protected function ksortRecursive(array &$array): void
    {
        \ksort($array);

        foreach ($array as &$value) {
            if (\is_array($value)) {
                $this->ksortRecursive($value);
            }
        }
    }
}
