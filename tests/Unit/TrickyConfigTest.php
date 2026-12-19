<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\Exceptions\InvalidConfigException;
use Fkrzski\TrickyApiSdk\TrickyConfig;

mutates(TrickyConfig::class, InvalidConfigException::class);

it('keeps what it is given', function (): void {
    $config = new TrickyConfig('MyApp/1.0', 1000, 2.5, 12.0, 3, 250, true);

    expect($config->userAgent)->toBe('MyApp/1.0')
        ->and($config->delayBetweenRequests)->toBe(1000)
        ->and($config->connectTimeout)->toBe(2.5)
        ->and($config->requestTimeout)->toBe(12.0)
        ->and($config->tries)->toBe(3)
        ->and($config->retryInterval)->toBe(250)
        ->and($config->exponentialBackoff)->toBeTrue();
});

it("sends once, without a delay and with Saloon's timeouts by default", function (): void {
    $config = new TrickyConfig('MyApp/1.0');

    expect($config->delayBetweenRequests)->toBe(0)
        ->and($config->connectTimeout)->toBeNull()
        ->and($config->requestTimeout)->toBeNull()
        ->and($config->tries)->toBe(1)
        ->and($config->retryInterval)->toBe(0)
        ->and($config->exponentialBackoff)->toBeFalse();
});

it('refuses a blank User-Agent', function (string $userAgent): void {
    expect(fn (): TrickyConfig => new TrickyConfig($userAgent))
        ->toThrow(InvalidConfigException::class, 'TrickyConfig::$userAgent cannot be blank. Name your application, as MyApp/1.0 (+https://example.com).');
})->with(['empty' => '', 'whitespace' => " \t"]);

it('refuses a negative delay', function (): void {
    expect(fn (): TrickyConfig => new TrickyConfig('MyApp/1.0', -1))
        ->toThrow(InvalidConfigException::class, 'TrickyConfig::$delayBetweenRequests cannot be negative, got -1. Pass milliseconds, 0 for no delay.');
});

it('takes a timeout of no limit or down to a millisecond', function (float $seconds): void {
    $config = new TrickyConfig('MyApp/1.0', connectTimeout: $seconds, requestTimeout: $seconds);

    expect($config->connectTimeout)->toBe($seconds)
        ->and($config->requestTimeout)->toBe($seconds);
})->with(['no limit' => 0.0, 'one millisecond' => 0.001, 'just under the cast limit' => 9.22e15]);

dataset('unusable timeouts', [
    'NAN' => [NAN, 'must be finite, got NAN.'],
    'INF' => [INF, 'must be finite, got INF.'],
    'negative' => [-0.5, 'cannot be negative, got -0.5.'],
    'under a millisecond' => [0.0009, 'must be 0 or at least 0.001, got 0.0009.'],
    'past the cast limit' => [PHP_INT_MAX / 1000, 'must be under PHP_INT_MAX / 1000, got 9.2233720368548E+15.'],
]);

it('refuses a connect timeout Guzzle cannot use', function (float $seconds, string $problem): void {
    expect(fn (): TrickyConfig => new TrickyConfig('MyApp/1.0', connectTimeout: $seconds))
        ->toThrow(InvalidConfigException::class, "TrickyConfig::\$connectTimeout {$problem} Pass seconds, 0 for no limit on Guzzle 8 and 300 s on Guzzle 7, or null for the default.");
})->with('unusable timeouts');

it('refuses a request timeout Guzzle cannot use', function (float $seconds, string $problem): void {
    expect(fn (): TrickyConfig => new TrickyConfig('MyApp/1.0', requestTimeout: $seconds))
        ->toThrow(InvalidConfigException::class, "TrickyConfig::\$requestTimeout {$problem} Pass seconds, 0 for no limit, or null for the default.");
})->with('unusable timeouts');

it('refuses fewer than one try', function (): void {
    expect(fn (): TrickyConfig => new TrickyConfig('MyApp/1.0', tries: 0))
        ->toThrow(InvalidConfigException::class, 'TrickyConfig::$tries must be at least 1, got 0. Pass the total number of attempts, 1 to never retry.');
});

it('refuses a negative retry interval', function (): void {
    expect(fn (): TrickyConfig => new TrickyConfig('MyApp/1.0', retryInterval: -1))
        ->toThrow(InvalidConfigException::class, 'TrickyConfig::$retryInterval cannot be negative, got -1. Pass milliseconds, 0 for no pause between attempts.');
});
