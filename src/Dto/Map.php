<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Map
{
    /**
     * @internal
     *
     * @param  string|null  $alias  A snake_case name some maps carry, as `family_residence`.
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public string $key,
        public string $name,
        public ?string $alias,
        public string $realm,
        public ?string $dlc,
        public string $description,
        public ?string $image,
        public array $payload,
    ) {}

    /** @internal */
    public static function fromRecord(Record $record): self
    {
        return new self(
            key: $record->key,
            name: $record->string('name'),
            alias: $record->nullableString('alias'),
            realm: $record->string('realm'),
            dlc: $record->nullableString('dlc'),
            description: $record->string('description'),
            image: $record->nullableString('image'),
            payload: $record->fields,
        );
    }
}
