<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Exceptions;

final class UnexpectedResponseException extends TrickyApiException
{
    /** @internal */
    public static function notJson(string $endpoint): self
    {
        return new self(sprintf('The %s endpoint did not answer with JSON.', $endpoint));
    }

    /** @internal */
    public static function notACollection(string $endpoint): self
    {
        return new self(sprintf('The %s endpoint did not answer with a collection of entries.', $endpoint));
    }

    /** @internal */
    public static function notAnEntry(string $endpoint, string $key): self
    {
        return new self(sprintf('The %s entry "%s" is not an object.', $endpoint, $key));
    }

    /** @internal */
    public static function invalidField(string $endpoint, string $key, string $field, string $expected): self
    {
        return new self(sprintf('The %s entry "%s" has no valid "%s" (%s expected).', $endpoint, $key, $field, $expected));
    }

    /** @internal */
    public static function notAnIndex(string $endpoint, string $key): self
    {
        return new self(sprintf('The %s entry "%s" is not keyed by its index.', $endpoint, $key));
    }
}
