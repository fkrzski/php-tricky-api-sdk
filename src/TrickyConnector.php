<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk;

use Fkrzski\TrickyApiSdk\Dto\Addon;
use Fkrzski\TrickyApiSdk\Dto\Character;
use Fkrzski\TrickyApiSdk\Dto\Dlc;
use Fkrzski\TrickyApiSdk\Dto\Item;
use Fkrzski\TrickyApiSdk\Dto\Map;
use Fkrzski\TrickyApiSdk\Dto\Offering;
use Fkrzski\TrickyApiSdk\Dto\Perk;
use Fkrzski\TrickyApiSdk\Dto\Shrine;
use Fkrzski\TrickyApiSdk\Exceptions\TrickyApiException;
use Fkrzski\TrickyApiSdk\Exceptions\TrickyConnectionException;
use Fkrzski\TrickyApiSdk\Http\Requests\GetAddonsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetCharactersRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetDlcsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetItemsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetMapsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetOfferingsRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetPerksRequest;
use Fkrzski\TrickyApiSdk\Http\Requests\GetShrineRequest;
use Override;
use Saloon\Config;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use Saloon\Traits\Plugins\HasTimeout;

final class TrickyConnector extends Connector
{
    use AlwaysThrowOnErrors;
    use HasTimeout;

    private int $requestsSent = 0;

    /**
     * Saloon's send() reads the retry settings straight off these properties.
     */
    public function __construct(
        public readonly TrickyConfig $trickyConfig,
    ) {
        $this->tries = $trickyConfig->tries;
        $this->retryInterval = $trickyConfig->retryInterval;
        $this->useExponentialBackoff = $trickyConfig->exponentialBackoff;
    }

    public function resolveBaseUrl(): string
    {
        return 'https://dbd.tricky.lol/api';
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    public function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json',
            'User-Agent' => $this->trickyConfig->userAgent,
        ];
    }

    #[Override]
    public function boot(PendingRequest $pendingRequest): void
    {
        if ($this->requestsSent++ > 0) {
            $pendingRequest->delay()->set($this->trickyConfig->delayBetweenRequests);
        }
    }

    public function getConnectTimeout(): float
    {
        return $this->trickyConfig->connectTimeout ?? Config::$defaultConnectionTimeout;
    }

    public function getRequestTimeout(): float
    {
        return $this->trickyConfig->requestTimeout ?? Config::$defaultRequestTimeout;
    }

    /**
     * Only what can change by the next attempt: the API unreachable, or a 5xx.
     */
    #[Override]
    public function handleRetry(FatalRequestException|RequestException $exception, Request $request): bool
    {
        return $exception instanceof FatalRequestException || $exception->getResponse()->serverError();
    }

    #[Override]
    public function send(Request $request, ?MockClient $mockClient = null, ?callable $handleRetry = null): Response
    {
        try {
            return parent::send($request, $mockClient, $handleRetry);
        } catch (FatalRequestException $exception) {
            throw TrickyConnectionException::fromFatalRequest($exception);
        } catch (RequestException $exception) {
            throw TrickyApiException::fromRequestException($exception);
        }
    }

    /**
     * @return list<Character>
     */
    public function characters(): array
    {
        $request = new GetCharactersRequest;

        return $request->createDtoFromResponse($this->send($request));
    }

    /**
     * @return list<Perk>
     */
    public function perks(): array
    {
        $request = new GetPerksRequest;

        return $request->createDtoFromResponse($this->send($request));
    }

    /**
     * @return list<Item>
     */
    public function items(): array
    {
        $request = new GetItemsRequest;

        return $request->createDtoFromResponse($this->send($request));
    }

    /**
     * @return list<Addon>
     */
    public function addons(): array
    {
        $request = new GetAddonsRequest;

        return $request->createDtoFromResponse($this->send($request));
    }

    /**
     * @return list<Offering>
     */
    public function offerings(): array
    {
        $request = new GetOfferingsRequest;

        return $request->createDtoFromResponse($this->send($request));
    }

    /**
     * @return list<Map>
     */
    public function maps(): array
    {
        $request = new GetMapsRequest;

        return $request->createDtoFromResponse($this->send($request));
    }

    /**
     * @return list<Dlc>
     */
    public function dlcs(): array
    {
        $request = new GetDlcsRequest;

        return $request->createDtoFromResponse($this->send($request));
    }

    /**
     * The week on sale now, or the week before it until the API catches up with a reset.
     */
    public function shrine(): Shrine
    {
        $request = new GetShrineRequest;

        return $request->createDtoFromResponse($this->send($request));
    }
}
