<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Exceptions;

final class InvalidConfigException extends TrickyApiException
{
    /** @internal */
    public static function blankUserAgent(): self
    {
        return new self('TrickyConfig::$userAgent cannot be blank. Name your application, as MyApp/1.0 (+https://example.com).');
    }

    /** @internal */
    public static function negativeDelay(int $milliseconds): self
    {
        return new self(sprintf(
            'TrickyConfig::$delayBetweenRequests cannot be negative, got %d. Pass milliseconds, 0 for no delay.',
            $milliseconds,
        ));
    }

    /** @internal */
    public static function timeoutNotFinite(string $option, float $seconds): self
    {
        // PHP 8.5 warns when NAN is cast to a string.
        return new self(sprintf(
            'TrickyConfig::$%s must be finite, got %s. %s',
            $option,
            is_nan($seconds) ? 'NAN' : $seconds,
            self::timeoutHint($option),
        ));
    }

    /** @internal */
    public static function negativeTimeout(string $option, float $seconds): self
    {
        return new self(sprintf('TrickyConfig::$%s cannot be negative, got %s. %s', $option, $seconds, self::timeoutHint($option)));
    }

    /** @internal */
    public static function timeoutUnderOneMillisecond(string $option, float $seconds): self
    {
        return new self(sprintf('TrickyConfig::$%s must be 0 or at least 0.001, got %s. %s', $option, $seconds, self::timeoutHint($option)));
    }

    /** @internal */
    public static function timeoutTooLarge(string $option, float $seconds): self
    {
        return new self(sprintf('TrickyConfig::$%s must be under PHP_INT_MAX / 1000, got %s. %s', $option, $seconds, self::timeoutHint($option)));
    }

    /** @internal */
    public static function tooFewTries(int $tries): self
    {
        return new self(sprintf(
            'TrickyConfig::$tries must be at least 1, got %d. Pass the total number of attempts, 1 to never retry.',
            $tries,
        ));
    }

    /** @internal */
    public static function negativeRetryInterval(int $milliseconds): self
    {
        return new self(sprintf(
            'TrickyConfig::$retryInterval cannot be negative, got %d. Pass milliseconds, 0 for no pause between attempts.',
            $milliseconds,
        ));
    }

    private static function timeoutHint(string $option): string
    {
        return $option === 'connectTimeout'
            ? 'Pass seconds, 0 for no limit on Guzzle 8 and 300 s on Guzzle 7, or null for the default.'
            : 'Pass seconds, 0 for no limit, or null for the default.';
    }
}
