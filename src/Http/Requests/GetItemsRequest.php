<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Item;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetItemsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/items';
    }

    /**
     * @return list<Item>
     */
    #[Override]
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(Item::fromRecord(...), Record::allFrom($response, 'items'));
    }
}
