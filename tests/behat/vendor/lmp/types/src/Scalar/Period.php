<?php
declare(strict_types=1);

namespace LMP\Types\Scalar;

use \DateInterval;

class Period extends NotEmptyString
{
    protected const CAPTURE_REGEX = '(?:([1-9][0-9]*)(ns|μs|ms|s|m|h|d|w|M|y) *)';

    protected array $units = [
        'y' => 0,
        'M' => 0,
        'w' => 0,
        'd' => 0,
        'h' => 0,
        'm' => 0,
        's' => 0,
        'ms' => 0,
        'μs' => 0,
        'ns' => 0,
    ];

    protected array $totals = [
        'y' => 0,
        'M' => 0,
        'w' => 0,
        'd' => 0,
        'h' => 0,
        'm' => 0,
        's' => 0,
        'ms' => 0,
        'μs' => 0,
        'ns' => 0,
    ];

    protected static array $order = [
        'ns' => 0,
        'μs' => 1,
        'ms' => 2,
        's' => 3,
        'm' => 4,
        'h' => 5,
        'd' => 6,
        'w' => 7,
        'M' => 8,
        'y' => 9,
    ];

    protected ?DateInterval $dateInterval = null;

    protected static array $multipliers = [
        'ns' => 1000,
        'μs' => 1000,
        'ms' => 1000,
        's' => 60,
        'm' => 60,
        'h' => 24,
        'd' => 7,
        'w' => 4,
        'M' => 12,
        'y' => 100,
    ];

    public function __construct($value)
    {
        $value = \trim($value);
        parent::__construct($value);

        if ('0' === $value) {
            return;
        }
        \preg_match_all('/' . static::CAPTURE_REGEX . '/', $value, $groups);

        foreach ($groups[2] as $i => $unit) {
            $this->units[$unit] = (int)$groups[1][$i];
            $this->totals[$unit] = (int)$groups[1][$i];
        }

        foreach (\array_keys($this->units) as $key) {
            if (isset($previousKey)) {
                $this->totals[$key] += $this->totals[$previousKey] * static::$multipliers[$key];
            }
            $previousKey = $key;
        }
    }

    public static function isValid($value): bool
    {
        $value = \trim($value);

        if (!parent::isValid($value)) {
            return false;
        }

        if ('0' === $value) {
            return true;
        }

        if (1 !== \preg_match('/^' . static::CAPTURE_REGEX . '{1,10}$/', $value)) {
            return false;
        }
        \preg_match_all('/' . static::CAPTURE_REGEX . '/', $value, $groups);

        if (\array_unique($groups[2]) !== $groups[2]) {
            return false;
        }

        foreach ($groups[2] as $i => $unit) {
            if (isset($groups[2][$i + 1]) && static::$order[$unit] < static::$order[$groups[2][$i + 1]]) {
                return false;
            }

            if ($groups[1][$i] >= static::$multipliers[$unit]) {
                return false;
            }
        }

        return true;
    }

    public function toNanoSeconds(): int
    {
        return $this->totals['ns'];
    }

    public function toMicroSeconds(): int
    {
        return $this->totals['μs'];
    }

    public function toMilliSeconds(): int
    {
        return $this->totals['ms'];
    }

    public function toSeconds(): int
    {
        return $this->totals['s'];
    }

    public function toMinutes(): int
    {
        return $this->totals['m'];
    }

    public function toHours(): int
    {
        return $this->totals['h'];
    }

    public function toDays(): int
    {
        return $this->totals['d'];
    }

    public function toWeeks(): int
    {
        return $this->totals['w'];
    }

    public function toMonths(): int
    {
        return $this->totals['M'];
    }

    public function toYears(): int
    {
        return $this->totals['y'];
    }

    public function toDateInterval(): DateInterval
    {
        if (!$this->dateInterval instanceof DateInterval) {
            $this->dateInterval = DateInterval::createFromDateString(\sprintf('%d years %d months %d days %d hours %d minutes %d seconds %d milliseconds %d microseconds', $this->getYears(), $this->getMonths(), $this->getWeeks() * 7 + $this->getDays(), $this->getHours(), $this->getMinutes(), $this->getSeconds(), $this->getMilliSeconds(), $this->getMicroSeconds()));
        }

        return $this->dateInterval;
    }

    public static function fromDateInterval(DateInterval $dateInterval): static
    {
        $string = '';
        $years = (int)$dateInterval->format('%y');

        if ($years > 0) {
            $string .= "{$years}y";
        }
        $months = (int)$dateInterval->format('%m');

        if ($months > 0) {
            $string .= " {$months}M";
        }
        $days = (int)$dateInterval->format('%d');
        $weeks = (int)($days / 7);

        if ($weeks > 0) {
            $string .= " {$weeks}w";
        }
        $days %= 7;

        if ($days > 0) {
            $string .= " {$days}d";
        }
        $hours = (int)$dateInterval->format('%h');

        if ($hours > 0) {
            $string .= " {$hours}h";
        }
        $minutes = (int)$dateInterval->format('%i');

        if ($minutes > 0) {
            $string .= " {$minutes}m";
        }
        $seconds = (int)$dateInterval->format('%s');

        if ($seconds > 0) {
            $string .= " {$seconds}s";
        }
        $microSeconds = (int)$dateInterval->format('%f');
        $milliseconds = (int)($microSeconds / 1000);

        if ($milliseconds > 0) {
            $string .= " {$milliseconds}ms";
        }
        $microSeconds %= 1000;

        if ($microSeconds > 0) {
            $string .= " {$microSeconds}μs";
        }

        return new static($string);
    }

    public function getNanoSeconds(): int
    {
        return $this->units['ns'];
    }

    public function getMicroSeconds(): int
    {
        return $this->units['μs'];
    }

    public function getMilliSeconds(): int
    {
        return $this->units['ms'];
    }

    public function getSeconds(): int
    {
        return $this->units['s'];
    }

    public function getMinutes(): int
    {
        return $this->units['m'];
    }

    public function getHours(): int
    {
        return $this->units['h'];
    }

    public function getDays(): int
    {
        return $this->units['d'];
    }

    public function getWeeks(): int
    {
        return $this->units['w'];
    }

    public function getMonths(): int
    {
        return $this->units['M'];
    }

    public function getYears(): int
    {
        return $this->units['y'];
    }
}
