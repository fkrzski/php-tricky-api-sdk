<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use Fkrzski\TrickyApiSdk\Enums\AddonType;
use Fkrzski\TrickyApiSdk\Enums\Rarity;
use Fkrzski\TrickyApiSdk\Enums\Role;
use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Addon
{
    /**
     * @internal
     *
     * @param  string|null  $kind  The kind of item it fits, as `flashlight`; null for a power's add-on.
     * @param  list<string>  $parents  Keys of the items or powers it fits, sometimes `DISABLED`.
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public string $key,
        public string $name,
        public Role $role,
        public AddonType $type,
        public ?string $kind,
        public Rarity $rarity,
        public bool $inBloodweb,
        public array $parents,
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
            role: $record->enum('role', Role::class),
            type: $record->enum('type', AddonType::class),
            kind: $record->nullableString('item_type'),
            rarity: $record->enum('rarity', Rarity::class),
            inBloodweb: $record->bool('bloodweb'),
            parents: $record->strings('parents'),
            description: $record->string('description'),
            image: $record->string('image'),
            payload: $record->fields,
        );
    }
}
