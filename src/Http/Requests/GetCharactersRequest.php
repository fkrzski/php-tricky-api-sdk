<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http\Requests;

use Fkrzski\TrickyApiSdk\Dto\Character;
use Fkrzski\TrickyApiSdk\Http\Record;
use Override;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

final class GetCharactersRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/characters';
    }

    /**
     * @return list<Character>
     */
    #[Override]
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(Character::fromRecord(...), Record::allFrom($response, 'characters'));
    }
}
