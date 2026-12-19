<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\Dto\Shrine;
use Fkrzski\TrickyApiSdk\Exceptions\TrickyApiException;
use Fkrzski\TrickyApiSdk\Exceptions\TrickyConnectionException;
use Fkrzski\TrickyApiSdk\Exceptions\UnexpectedResponseException;
use Fkrzski\TrickyApiSdk\Http\Record;
use Fkrzski\TrickyApiSdk\Http\Requests\GetPerksRequest;
use Fkrzski\TrickyApiSdk\TrickyConfig;
use Fkrzski\TrickyApiSdk\TrickyConnector;
use GuzzleHttp\RequestOptions;
use Saloon\Config;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

mutates(TrickyConnector::class, Record::class, TrickyApiException::class, TrickyConnectionException::class, UnexpectedResponseException::class);

it('asks the API under its own name', function (): void {
    $mockClient = answering('{}');

    connectorAnswering($mockClient, new TrickyConfig('MyApp/1.0 (+https://example.com)'))->perks();

    $pendingRequest = $mockClient->getLastPendingRequest();

    expect($pendingRequest?->getUrl())->toBe('https://dbd.tricky.lol/api/perks')
        ->and($pendingRequest?->headers()->get('User-Agent'))->toBe('MyApp/1.0 (+https://example.com)')
        ->and($pendingRequest?->headers()->get('Accept'))->toBe('application/json');
});

it('reads every endpoint from its own path', function (string $method, string $path): void {
    $mockClient = answering('{}');

    connectorAnswering($mockClient)->{$method}();

    expect($mockClient->getLastPendingRequest()?->getUrl())->toBe('https://dbd.tricky.lol/api/'.$path);
})->with([
    ['characters', 'characters'],
    ['perks', 'perks'],
    ['items', 'items'],
    ['addons', 'addons'],
    ['offerings', 'offerings'],
    ['maps', 'maps'],
    ['dlcs', 'dlc'],
]);

it('waits before every request after the first', function (): void {
    $sleeps = [];
    Config::sleepUsing(static function (int $microseconds) use (&$sleeps): void {
        $sleeps[] = $microseconds;
    });

    $connector = connectorAnswering(
        new MockClient([MockResponse::make('{}'), MockResponse::make('{}'), MockResponse::make('{}')]),
        new TrickyConfig('Tests/1.0', delayBetweenRequests: 1000),
    );

    $connector->perks();

    expect($sleeps)->toBeEmpty();

    $connector->items();
    $connector->maps();

    expect($sleeps)->toBe([1_000_000, 1_000_000]);
});

it("times out after Saloon's defaults unless told otherwise", function (): void {
    $pendingRequest = connectorAnswering(answering('{}'))->createPendingRequest(new GetPerksRequest);

    expect($pendingRequest->config()->get(RequestOptions::CONNECT_TIMEOUT))->toBe((float) Config::$defaultConnectionTimeout)
        ->and($pendingRequest->config()->get(RequestOptions::TIMEOUT))->toBe((float) Config::$defaultRequestTimeout);
});

it('times out after the configured seconds', function (): void {
    $config = new TrickyConfig('Tests/1.0', connectTimeout: 2.5, requestTimeout: 12.0);
    $pendingRequest = connectorAnswering(answering('{}'), $config)->createPendingRequest(new GetPerksRequest);

    expect($pendingRequest->config()->get(RequestOptions::CONNECT_TIMEOUT))->toBe(2.5)
        ->and($pendingRequest->config()->get(RequestOptions::TIMEOUT))->toBe(12.0);
});

it('sends once by default', function (): void {
    $mockClient = new MockClient([MockResponse::make('Bad Gateway', 502), MockResponse::make('{}')]);

    expect(fn (): array => connectorAnswering($mockClient)->perks())->toThrow(TrickyApiException::class);

    $mockClient->assertSentCount(1);
});

it('retries a server error and an unreachable API after the interval', function (): void {
    $sleeps = [];
    Config::sleepUsing(static function (int $microseconds) use (&$sleeps): void {
        $sleeps[] = $microseconds;
    });

    $mockClient = new MockClient([
        MockResponse::make('Bad Gateway', 502),
        MockResponse::make()->throw(static fn (PendingRequest $pendingRequest): FatalRequestException => new FatalRequestException(new RuntimeException('Connection refused'), $pendingRequest)),
        MockResponse::make('{}'),
    ]);

    $perks = connectorAnswering($mockClient, new TrickyConfig('Tests/1.0', tries: 3, retryInterval: 250))->perks();

    expect($perks)->toBeEmpty()
        ->and($sleeps)->toBe([250_000, 250_000]);
});

it('doubles the interval with exponential backoff', function (): void {
    $sleeps = [];
    Config::sleepUsing(static function (int $microseconds) use (&$sleeps): void {
        $sleeps[] = $microseconds;
    });

    $mockClient = new MockClient([MockResponse::make('', 500), MockResponse::make('', 503), MockResponse::make('{}')]);

    connectorAnswering($mockClient, new TrickyConfig('Tests/1.0', tries: 3, retryInterval: 100, exponentialBackoff: true))->perks();

    expect($sleeps)->toBe([100_000, 200_000]);
});

it('waits the delay before a retry too', function (): void {
    $sleeps = [];
    Config::sleepUsing(static function (int $microseconds) use (&$sleeps): void {
        $sleeps[] = $microseconds;
    });

    $mockClient = new MockClient([MockResponse::make('', 500), MockResponse::make('{}')]);

    connectorAnswering($mockClient, new TrickyConfig('Tests/1.0', delayBetweenRequests: 1000, tries: 2, retryInterval: 250))->perks();

    expect($sleeps)->toBe([250_000, 1_000_000]);
});

it('does not retry a client error', function (): void {
    $mockClient = new MockClient([MockResponse::make('Not Found', 404), MockResponse::make('{}')]);

    $exception = thrownBy(fn (): array => connectorAnswering($mockClient, new TrickyConfig('Tests/1.0', tries: 3))->perks(), TrickyApiException::class);

    expect($exception->getCode())->toBe(404);
    $mockClient->assertSentCount(1);
});

it('fails with the last answer once the tries run out', function (): void {
    $mockClient = new MockClient([MockResponse::make('Bad Gateway', 502), MockResponse::make('Service Unavailable', 503)]);

    $exception = thrownBy(fn (): array => connectorAnswering($mockClient, new TrickyConfig('Tests/1.0', tries: 2))->perks(), TrickyApiException::class);

    expect($exception->getMessage())->toBe('The perks endpoint answered with HTTP 503.')
        ->and($exception->response?->body())->toBe('Service Unavailable');
    $mockClient->assertSentCount(2);
});

it('fails on an error status with the answer', function (): void {
    $exception = thrownBy(fn (): array => connectorAnswering(answering('Bad Gateway', 502))->perks(), TrickyApiException::class);

    expect($exception)->not->toBeInstanceOf(TrickyConnectionException::class)
        ->and($exception->getMessage())->toBe('The perks endpoint answered with HTTP 502.')
        ->and($exception->getCode())->toBe(502)
        ->and($exception->response?->body())->toBe('Bad Gateway')
        ->and($exception->getPrevious())->toBeInstanceOf(RequestException::class);
});

it('fails when the API cannot be reached', function (): void {
    $mockClient = new MockClient([
        MockResponse::make()->throw(static fn (PendingRequest $pendingRequest): FatalRequestException => new FatalRequestException(new RuntimeException('Connection refused'), $pendingRequest)),
    ]);

    $exception = thrownBy(fn (): array => connectorAnswering($mockClient)->dlcs(), TrickyConnectionException::class);

    expect($exception->getMessage())->toBe('Could not reach the dlc endpoint: Connection refused')
        ->and($exception->getCode())->toBe(0)
        ->and($exception->response)->toBeNull()
        ->and($exception->getPrevious())->toBeInstanceOf(FatalRequestException::class);
});

it('fails on a body that is not JSON', function (): void {
    expect(fn (): array => connectorAnswering(answering('<html>'))->perks())
        ->toThrow(UnexpectedResponseException::class, 'The perks endpoint did not answer with JSON.');
});

it('fails on JSON that is no collection', function (): void {
    expect(fn (): array => connectorAnswering(answering('"maintenance"'))->items())
        ->toThrow(UnexpectedResponseException::class, 'The items endpoint did not answer with a collection of entries.');
});

it('fails on an entry that is no object', function (): void {
    expect(fn (): array => connectorAnswering(answering('{"0": {"id": "Dwight"}, "1": "Meg"}'))->characters())
        ->toThrow(UnexpectedResponseException::class, 'The characters entry "1" is not an object.');
});

it('reads an empty answer as no entries', function (string $body): void {
    expect(connectorAnswering(answering($body))->dlcs())->toBeEmpty();
})->with(['object' => '{}', 'list' => '[]', 'nothing' => '']);

it('fails on a single entry that is no object', function (): void {
    expect(fn (): Shrine => connectorAnswering(answering('"maintenance"'))->shrine())
        ->toThrow(UnexpectedResponseException::class, 'The shrine entry "current" is not an object.');
});

it('fails on a single entry that is not JSON', function (): void {
    expect(fn (): Shrine => connectorAnswering(answering('<html>'))->shrine())
        ->toThrow(UnexpectedResponseException::class, 'The shrine endpoint did not answer with JSON.');
});
