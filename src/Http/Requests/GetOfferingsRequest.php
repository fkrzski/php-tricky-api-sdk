<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Offering;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetOfferingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/offerings';
    }

    /**
     * @return list<Offering>
     */
    #[Override]
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(Offering::fromRecord(...), Record::allFrom($response, 'offerings'));
    }
}
