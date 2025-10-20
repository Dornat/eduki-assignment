<?php
declare(strict_types=1);

namespace LMP\Result;

use LMP\Types\Scalar\NotEmptyString;

final class Err extends Result
{
    private NotEmptyString $message;

    public function __construct(NotEmptyString $message)
    {
        $this->message = $message;
    }

    public function getMessage(): ?NotEmptyString
    {
        return $this->message;
    }

    public static function fromString(string $message): Err
    {
        return new Err(new NotEmptyString($message));
    }

    public function __toString(): string
    {
        return (string)$this->message;
    }
}
