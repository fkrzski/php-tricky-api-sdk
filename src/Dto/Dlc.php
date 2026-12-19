<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use DateTimeImmutable;
use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Dlc
{
    /**
     * @internal
     *
     * @param  DateTimeImmutable|null  $releasedAt  Null where the API gives the time as 0.
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public string $key,
        public ?string $name,
        public ?int $steamAppId,
        public ?DateTimeImmutable $releasedAt,
        public array $payload,
    ) {}

    /** @internal */
    public static function fromRecord(Record $record): self
    {
        $releasedAt = $record->int('time');

        return new self(
            key: $record->key,
            name: $record->nullableString('name'),
            steamAppId: $record->nullableInt('steamid'),
            releasedAt: $releasedAt === 0 ? null : new DateTimeImmutable('@'.$releasedAt),
            payload: $record->fields,
        );
    }
}
