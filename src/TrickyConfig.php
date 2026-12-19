<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk;

use Fkrzski\TrickyApiSdk\Exceptions\InvalidConfigException;

final readonly class TrickyConfig
{
    /**
     * @param  int  $delayBetweenRequests  Milliseconds before every request after the connector's first, retries included.
     * @param  float|null  $connectTimeout  Seconds, null for Saloon's default.
     * @param  float|null  $requestTimeout  Seconds, null for Saloon's default.
     * @param  int  $retryInterval  Milliseconds, where the timeouts take seconds.
     */
    public function __construct(
        public string $userAgent,
        public int $delayBetweenRequests = 0,
        public ?float $connectTimeout = null,
        public ?float $requestTimeout = null,
        public int $tries = 1,
        public int $retryInterval = 0,
        public bool $exponentialBackoff = false,
    ) {
        if (trim($userAgent) === '') {
            throw InvalidConfigException::blankUserAgent();
        }

        if ($delayBetweenRequests < 0) {
            throw InvalidConfigException::negativeDelay($delayBetweenRequests);
        }

        $this->assertTimeout('connectTimeout', $connectTimeout);
        $this->assertTimeout('requestTimeout', $requestTimeout);

        if ($tries < 1) {
            throw InvalidConfigException::tooFewTries($tries);
        }

        if ($retryInterval < 0) {
            throw InvalidConfigException::negativeRetryInterval($retryInterval);
        }
    }

    private function assertTimeout(string $option, ?float $seconds): void
    {
        if ($seconds === null) {
            return;
        }

        if (! is_finite($seconds)) {
            throw InvalidConfigException::timeoutNotFinite($option, $seconds);
        }

        if ($seconds < 0) {
            throw InvalidConfigException::negativeTimeout($option, $seconds);
        }

        // Guzzle counts in whole milliseconds and refuses a positive value that rounds to none.
        if ($seconds > 0 && $seconds < 0.001) {
            throw InvalidConfigException::timeoutUnderOneMillisecond($option, $seconds);
        }

        // Guzzle casts the milliseconds to int, which PHP cannot do past PHP_INT_MAX.
        if ($seconds >= PHP_INT_MAX / 1000) {
            throw InvalidConfigException::timeoutTooLarge($option, $seconds);
        }
    }
}
