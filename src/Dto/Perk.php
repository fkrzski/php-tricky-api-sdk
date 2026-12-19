<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use Fkrzski\TrickyApiSdk\Enums\Role;
use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Perk
{
    /**
     * @internal
     *
     * @param  int|null  $characterIndex  Null for a perk every character can learn.
     * @param  list<string>  $categories
     * @param  int|null  $teachableLevel  The character's level that makes it a teachable, null when none does.
     * @param  string  $description  Game HTML with `{Tunable.…}`, `{Keyword.…}` and `{Input.…}` placeholders.
     * @param  array<array-key, list<int|float>>  $tunables  A value per tier, keyed by the placeholder's last part in lower case.
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public string $key,
        public string $name,
        public Role $role,
        public ?int $characterIndex,
        public array $categories,
        public ?int $teachableLevel,
        public string $description,
        public array $tunables,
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
            characterIndex: $record->nullableInt('character'),
            categories: $record->strings('categories'),
            teachableLevel: $record->int('teachable') ?: null,
            description: $record->string('description'),
            tunables: $record->numberLists('tunables'),
            image: $record->string('image'),
            payload: $record->fields,
        );
    }
}
