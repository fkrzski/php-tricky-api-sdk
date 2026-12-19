<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use Fkrzski\TrickyApiSdk\Enums\Rarity;
use Fkrzski\TrickyApiSdk\Enums\Role;
use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Offering
{
    /**
     * @internal
     *
     * @param  Role|null  $role  Null for an offering both sides can burn.
     * @param  string  $type  What it affects, as `points` or `world`.
     * @param  list<string>  $tags
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public string $key,
        public string $name,
        public ?Role $role,
        public string $type,
        public Rarity $rarity,
        public array $tags,
        public bool $retired,
        public string $description,
        public string $image,
        public array $payload,
    ) {}

    /** @internal */
    public static function fromRecord(Record $record): self
    {
        return new self(
            key: $record->key,
            name: $record->string('name'),
            role: $record->nullableEnum('role', Role::class),
            type: $record->string('type'),
            rarity: $record->enum('rarity', Rarity::class),
            tags: $record->strings('tags'),
            retired: $record->bool('retired'),
            description: $record->string('description'),
            image: $record->string('image'),
            payload: $record->fields,
        );
    }
}
