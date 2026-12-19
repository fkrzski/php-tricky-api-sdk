<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Dto;

use Fkrzski\TrickyApiSdk\Http\Record;

final readonly class ShrinePerk
{
    /** @internal */
    public function __construct(
        public string $perkKey,
        public int $bloodpoints,
        public int $shards,
    ) {}

    /** @internal */
    public static function fromRecord(Record $record): self
    {
        return new self(
            perkKey: $record->string('id'),
            bloodpoints: $record->int('bloodpoints'),
            shards: $record->int('shards'),
        );
    }
}
