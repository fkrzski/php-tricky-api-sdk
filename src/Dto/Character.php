<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use Fkrzski\TrickyApiSdk\Enums\Difficulty;
use Fkrzski\TrickyApiSdk\Enums\Gender;
use Fkrzski\TrickyApiSdk\Enums\Height;
use Fkrzski\TrickyApiSdk\Enums\Role;
use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Character
{
    /**
     * @internal
     *
     * @param  int  $index  What a perk's `characterIndex` points at.
     * @param  string|null  $power  The key of the killer's power among the items.
     * @param  list<string>  $perks  Keys of its perks.
     * @param  list<string>  $outfit  Keys of the cosmetics it starts with.
     * @param  array<array-key, int|float>  $tunables  The killer's base values, as `MaxWalkSpeed`; empty for a survivor.
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public string $key,
        public int $index,
        public string $name,
        public Role $role,
        public Difficulty $difficulty,
        public Gender $gender,
        public Height $height,
        public ?string $dlc,
        public ?string $power,
        public array $perks,
        public string $bio,
        public string $story,
        public string $image,
        public array $outfit,
        public array $tunables,
        public array $payload,
    ) {}

    /** @internal */
    public static function fromRecord(Record $record): self
    {
        return new self(
            key: $record->string('id'),
            index: $record->index(),
            name: $record->string('name'),
            role: $record->enum('role', Role::class),
            difficulty: $record->enum('difficulty', Difficulty::class),
            gender: $record->enum('gender', Gender::class),
            height: $record->enum('height', Height::class),
            dlc: $record->nullableString('dlc'),
            power: $record->nullableString('item'),
            perks: $record->strings('perks'),
            bio: $record->string('bio'),
            story: $record->string('story'),
            image: $record->string('image'),
            outfit: $record->strings('outfit'),
            tunables: $record->numberMap('tunables'),
            payload: $record->fields,
        );
    }
}
