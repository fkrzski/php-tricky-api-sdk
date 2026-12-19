<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use DateTimeImmutable;
use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class Shrine
{
    /**
     * @internal
     *
     * @param  list<ShrinePerk>  $perks
     * @param  DateTimeImmutable  $endsAt  The week's last second, one before the next week starts.
     * @param  array<array-key, mixed>  $payload
     */
    public function __construct(
        public int $id,
        public array $perks,
        public DateTimeImmutable $startsAt,
        public DateTimeImmutable $endsAt,
        public array $payload,
    ) {}

    /** @internal */
    public static function fromRecord(Record $record): self
    {
        return new self(
            id: $record->int('id'),
            perks: array_map(ShrinePerk::fromRecord(...), $record->records('perks')),
            startsAt: new DateTimeImmutable('@'.$record->int('start')),
            endsAt: new DateTimeImmutable('@'.$record->int('end')),
            payload: $record->fields,
        );
    }
}
