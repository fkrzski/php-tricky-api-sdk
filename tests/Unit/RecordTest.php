<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\Enums\Role;
use Fkrzski\TrickyApiSdk\Exceptions\UnexpectedResponseException;
use Fkrzski\TrickyApiSdk\Http\Record;

mutates(Record::class);

/**
 * @param  array<array-key, mixed>  $fields
 */
function perkRecord(array $fields): Record
{
    return new Record('perks', 'Bond', $fields);
}

it('reads its key as an index', function (string $key, int $index): void {
    expect(new Record('characters', $key, [])->index())->toBe($index);
})->with([
    'survivor' => ['0', 0],
    'killer' => ['268435461', 268435461],
]);

it('refuses a key that is no index', function (string $key): void {
    expect(fn (): int => new Record('characters', $key, [])->index())
        ->toThrow(UnexpectedResponseException::class, sprintf('The characters entry "%s" is not keyed by its index.', $key));
})->with(['name' => 'Dwight', 'empty' => '', 'negative' => '-1']);

it('reads a string', function (): void {
    expect(perkRecord(['name' => 'Bond'])->string('name'))->toBe('Bond');
});

it('refuses a missing or mistyped string', function (array $fields): void {
    expect(fn (): string => perkRecord($fields)->string('name'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "name" (string expected).');
})->with([
    'missing' => [[]],
    'null' => [['name' => null]],
    'number' => [['name' => 1]],
]);

it('reads a nullable string', function (array $fields, ?string $expected): void {
    expect(perkRecord($fields)->nullableString('name'))->toBe($expected);
})->with([
    'string' => [['name' => 'Bond'], 'Bond'],
    'null' => [['name' => null], null],
    'missing' => [[], null],
]);

it('refuses a mistyped nullable string', function (): void {
    expect(fn (): ?string => perkRecord(['name' => 1])->nullableString('name'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "name" (string or null expected).');
});

it('reads an integer', function (): void {
    expect(perkRecord(['teachable' => 40])->int('teachable'))->toBe(40);
});

it('refuses a missing or mistyped integer', function (array $fields): void {
    expect(fn (): int => perkRecord($fields)->int('teachable'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "teachable" (integer expected).');
})->with([
    'missing' => [[]],
    'null' => [['teachable' => null]],
    'string' => [['teachable' => '40']],
]);

it('reads a nullable integer', function (array $fields, ?int $expected): void {
    expect(perkRecord($fields)->nullableInt('character'))->toBe($expected);
})->with([
    'integer' => [['character' => 0], 0],
    'null' => [['character' => null], null],
    'missing' => [[], null],
]);

it('refuses a mistyped nullable integer', function (): void {
    expect(fn (): ?int => perkRecord(['character' => 1.5])->nullableInt('character'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "character" (integer or null expected).');
});

it('reads 0 and 1 as a boolean', function (int $value, bool $expected): void {
    expect(perkRecord(['bloodweb' => $value])->bool('bloodweb'))->toBe($expected);
})->with(['1' => [1, true], '0' => [0, false]]);

it('refuses anything but 0 or 1 as a boolean', function (array $fields): void {
    expect(fn (): bool => perkRecord($fields)->bool('bloodweb'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "bloodweb" (0 or 1 expected).');
})->with([
    'missing' => [[]],
    'null' => [['bloodweb' => null]],
    'JSON boolean' => [['bloodweb' => true]],
    'other number' => [['bloodweb' => 2]],
]);

it('reads a list of strings', function (array $fields, array $expected): void {
    expect(perkRecord($fields)->strings('categories'))->toBe($expected);
})->with([
    'strings' => [['categories' => ['support', 'aura']], ['support', 'aura']],
    'empty' => [['categories' => []], []],
    'null' => [['categories' => null], []],
    'missing' => [[], []],
]);

it('refuses a mistyped list of strings', function (array $fields): void {
    expect(fn (): array => perkRecord($fields)->strings('categories'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "categories" (list of strings expected).');
})->with([
    'string' => [['categories' => 'support']],
    'number in the list' => [['categories' => ['support', 1]]],
]);

it('reads lists of numbers by name', function (): void {
    $tunables = ['aurarevealdistance' => [20, 28, 36], 'enduranceduration' => [0.5]];

    expect(perkRecord(['tunables' => $tunables])->numberLists('tunables'))->toBe($tunables);
});

it('reads an empty map of number lists', function (): void {
    expect(perkRecord(['tunables' => []])->numberLists('tunables'))->toBeEmpty();
});

it('refuses a mistyped map of number lists', function (array $fields): void {
    expect(fn (): array => perkRecord($fields)->numberLists('tunables'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "tunables" (map of number lists expected).');
})->with([
    'missing' => [[]],
    'null' => [['tunables' => null]],
    'number instead of a list' => [['tunables' => ['aurarevealdistance' => 20]]],
    'string in a list' => [['tunables' => ['aurarevealdistance' => [20, '28']]]],
]);

it('reads numbers by name', function (): void {
    $tunables = ['MaxWalkSpeed' => 460, 'StalkRate' => 0.5];

    expect(perkRecord(['tunables' => $tunables])->numberMap('tunables'))->toBe($tunables);
});

it('reads a missing or null map of numbers as empty', function (array $fields): void {
    expect(perkRecord($fields)->numberMap('tunables'))->toBeEmpty();
})->with(['null' => [['tunables' => null]], 'missing' => [[]]]);

it('refuses a mistyped map of numbers', function (array $fields): void {
    expect(fn (): array => perkRecord($fields)->numberMap('tunables'))
        ->toThrow(UnexpectedResponseException::class, 'The perks entry "Bond" has no valid "tunables" (map of numbers expected).');
})->with([
    'number' => [['tunables' => 460]],
    'string in the map' => [['tunables' => ['MaxWalkSpeed' => 460, 'StalkRate' => '0.5']]],
    'list in the map' => [['tunables' => ['TerrorRadius' => [2400, 3200]]]],
]);

it('reads an enum', function (): void {
    expect(perkRecord(['role' => 'killer'])->enum('role', Role::class))->toBe(Role::Killer);
});

it('refuses an unknown enum value', function (): void {
    expect(fn (): Role => perkRecord(['role' => 'spectator'])->enum('role', Role::class))
        ->toThrow(UnexpectedResponseException::class, sprintf('The perks entry "Bond" has no valid "role" (%s expected).', Role::class));
});

it('reads a nullable enum', function (array $fields, ?Role $expected): void {
    expect(perkRecord($fields)->nullableEnum('role', Role::class))->toBe($expected);
})->with([
    'value' => [['role' => 'survivor'], Role::Survivor],
    'null' => [['role' => null], null],
    'missing' => [[], null],
]);

it('refuses an unknown nullable enum value', function (): void {
    expect(fn (): ?Role => perkRecord(['role' => 'spectator'])->nullableEnum('role', Role::class))
        ->toThrow(UnexpectedResponseException::class, sprintf('The perks entry "Bond" has no valid "role" (%s expected).', Role::class));
});

it('reads the entries of a nested list, each named by its path', function (): void {
    $records = new Record('shrine', 'current', ['perks' => [['id' => 'Bond'], ['id' => 'Kindred']]])->records('perks');

    expect($records)->toEqual([
        new Record('shrine', 'current.perks.0', ['id' => 'Bond']),
        new Record('shrine', 'current.perks.1', ['id' => 'Kindred']),
    ]);
});

it('refuses a missing or mistyped nested list', function (array $fields): void {
    expect(fn (): array => new Record('shrine', 'current', $fields)->records('perks'))
        ->toThrow(UnexpectedResponseException::class, 'The shrine entry "current" has no valid "perks" (list of objects expected).');
})->with([
    'missing' => [[]],
    'string' => [['perks' => 'Bond']],
    'string in the list' => [['perks' => [['id' => 'Bond'], 'Kindred']]],
]);
