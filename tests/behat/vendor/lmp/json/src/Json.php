<?php
declare(strict_types=1);

namespace LMP\Json;

use LMP\Result\{Err, Ok, Result};
use LMP\Types\Scalar\NotEmptyString;

class Json
{
    /**
     * @return Ok<string>|Err
     */
    public static function encode($data, int $flags = \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_LINE_TERMINATORS, int $depth = 512): Result
    {
        $result = \json_encode($data, $flags, $depth);

        if (false === $result) {
            return Err::fromString(\json_last_error_msg());
        }

        return new Ok($result);
    }

    /**
     * @param NotEmptyString data
     *
     * @return Ok<array|int|bool|float|string|object>|Err
     */
    public static function decode(NotEmptyString $data, bool $associative = true, int $flags = \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_LINE_TERMINATORS, int $depth = 512): Result
    {
        $trimmedData = \trim($data->getValue());
        $lowerData = \strtolower($trimmedData);

        switch ($lowerData) {
            case 'false':
                return new Ok(false);
            case 'true':
                return new Ok(true);
            case 'null':
                return new Ok(null);
            default:
                $result = \json_decode($data->getValue(), $associative, $depth, $flags);

                if (false === $result) {
                    return Err::fromString(\json_last_error_msg());
                }

                return new Ok($result);
        }
    }
}
