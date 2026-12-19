<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Shrine;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetShrineRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/shrine';
    }

    #[Override]
    public function createDtoFromResponse(Response $response): Shrine
    {
        return Shrine::fromRecord(Record::oneFrom($response, 'shrine', 'current'));
    }
}
