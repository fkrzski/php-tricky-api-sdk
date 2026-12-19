<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Perk;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetPerksRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/perks';
    }

    /**
     * @return list<Perk>
     */
    #[Override]
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(Perk::fromRecord(...), Record::allFrom($response, 'perks'));
    }
}
