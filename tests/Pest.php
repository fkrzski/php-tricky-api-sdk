<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\TrickyConfig;
use Fkrzski\TrickyApiSdk\TrickyConnector;
use Saloon\Config;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

Config::preventStrayRequests();

pest()->afterEach(fn () => Config::sleepUsing(null));

function apiFixture(string $endpoint): string
{
    return (string) file_get_contents(__DIR__."/Fixtures/{$endpoint}.json");
}

function connectorAnswering(MockClient $mockClient, TrickyConfig $config = new TrickyConfig('Tests/1.0')): TrickyConnector
{
    return new TrickyConnector($config)->withMockClient($mockClient);
}

function answering(string $body, int $status = 200): MockClient
{
    return new MockClient([MockResponse::make($body, $status)]);
}

/**
 * @template TException of Throwable
 *
 * @param  class-string<TException>  $class
 * @return TException
 */
function thrownBy(Closure $call, string $class): Throwable
{
    try {
        $call();
    } catch (Throwable $throwable) {
        return $throwable instanceof $class ? $throwable : throw $throwable;
    }

    throw new LogicException(sprintf('Nothing threw %s.', $class));
}
