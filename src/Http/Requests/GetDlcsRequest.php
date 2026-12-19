<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Dlc;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetDlcsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/dlc';
    }

    /**
     * @return list<Dlc>
     */
    #[Override]
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(Dlc::fromRecord(...), Record::allFrom($response, 'dlc'));
    }
}
