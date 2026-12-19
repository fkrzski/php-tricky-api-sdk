<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use Fkrzski\TrickyApiSdk\Enums\ItemType;
use Fkrzski\TrickyApiSdk\Enums\Rarity;
use Fkrzski\TrickyApiSdk\Enums\Role;
use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Item
{
    /**
     * @internal
     *
     * @param  string|null  $kind  What the survivor carries, as `toolbox`; null for a power and the special items.
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public string $key,
        public ?string $name,
        public ?Role $role,
        public ItemType $type,
        public ?string $kind,
        public Rarity $rarity,
        public bool $inBloodweb,
        public ?string $event,
        public ?string $description,
        public string $image,
        public array $payload,
    ) {}

    /** @internal */
    public static function fromRecord(Record $record): self
    {
        return new self(
            key: $record->key,
            name: $record->nullableString('name'),
            role: $record->nullableEnum('role', Role::class),
            type: $record->enum('type', ItemType::class),
            kind: $record->nullableString('item_type'),
            rarity: $record->enum('rarity', Rarity::class),
            inBloodweb: $record->bool('bloodweb'),
            event: $record->nullableString('event'),
            description: $record->nullableString('description'),
            image: $record->string('image'),
            payload: $record->fields,
        );
    }
}
