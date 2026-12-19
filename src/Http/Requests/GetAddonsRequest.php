<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Addon;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetAddonsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/addons';
    }

    /**
     * @return list<Addon>
     */
    #[Override]
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(Addon::fromRecord(...), Record::allFrom($response, 'addons'));
    }
}
