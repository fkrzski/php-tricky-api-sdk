<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Map;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetMapsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/maps';
    }

    /**
     * @return list<Map>
     */
    #[Override]
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(Map::fromRecord(...), Record::allFrom($response, 'maps'));
    }
}
