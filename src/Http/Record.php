<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Http;

use BackedEnum;
use Fkrzski\TrickyApiSdk\Exceptions\UnexpectedResponseException;
use JsonException;
use Saloon\Http\Response;

/** @internal */
final readonly class Record
{
    /**
     * @param  array<array-key, mixed>  $fields
     */
    public function __construct(
        public string $endpoint,
        public string $key,
        public array $fields,
    ) {}

    /**
     * @return list<self>
     */
    public static function allFrom(Response $response, string $endpoint): array
    {
        $body = self::decode($response, $endpoint);

        if (! is_array($body)) {
            throw UnexpectedResponseException::notACollection($endpoint);
        }

        $records = [];

        foreach ($body as $key => $fields) {
            $records[] = is_array($fields)
                ? new self($endpoint, (string) $key, $fields)
                : throw UnexpectedResponseException::notAnEntry($endpoint, (string) $key);
        }

        return $records;
    }

    public static function oneFrom(Response $response, string $endpoint, string $key): self
    {
        $fields = self::decode($response, $endpoint);

        return is_array($fields) ? new self($endpoint, $key, $fields) : throw UnexpectedResponseException::notAnEntry($endpoint, $key);
    }

    public function index(): int
    {
        return ctype_digit($this->key)
            ? (int) $this->key
            : throw UnexpectedResponseException::notAnIndex($this->endpoint, $this->key);
    }

    public function string(string $field): string
    {
        $value = $this->fields[$field] ?? null;

        return is_string($value) ? $value : throw $this->invalid($field, 'string');
    }

    public function nullableString(string $field): ?string
    {
        $value = $this->fields[$field] ?? null;

        return $value === null || is_string($value) ? $value : throw $this->invalid($field, 'string or null');
    }

    public function int(string $field): int
    {
        $value = $this->fields[$field] ?? null;

        return is_int($value) ? $value : throw $this->invalid($field, 'integer');
    }

    public function nullableInt(string $field): ?int
    {
        $value = $this->fields[$field] ?? null;

        return $value === null || is_int($value) ? $value : throw $this->invalid($field, 'integer or null');
    }

    public function bool(string $field): bool
    {
        $value = $this->fields[$field] ?? null;

        return $value === 0 || $value === 1 ? $value === 1 : throw $this->invalid($field, '0 or 1');
    }

    /**
     * @return list<string>
     */
    public function strings(string $field): array
    {
        $values = $this->fields[$field] ?? [];

        if (! is_array($values)) {
            throw $this->invalid($field, 'list of strings');
        }

        $strings = [];

        foreach ($values as $value) {
            $strings[] = is_string($value) ? $value : throw $this->invalid($field, 'list of strings');
        }

        return $strings;
    }

    /**
     * @return list<self>
     */
    public function records(string $field): array
    {
        $entries = $this->fields[$field] ?? null;

        if (! is_array($entries)) {
            throw $this->invalid($field, 'list of objects');
        }

        $records = [];

        foreach ($entries as $index => $fields) {
            $records[] = is_array($fields)
                ? new self($this->endpoint, sprintf('%s.%s.%s', $this->key, $field, $index), $fields)
                : throw $this->invalid($field, 'list of objects');
        }

        return $records;
    }

    /**
     * @return array<array-key, int|float>
     */
    public function numberMap(string $field): array
    {
        $values = $this->fields[$field] ?? [];

        if (! is_array($values)) {
            throw $this->invalid($field, 'map of numbers');
        }

        $numbers = [];

        foreach ($values as $name => $value) {
            $numbers[$name] = is_int($value) || is_float($value) ? $value : throw $this->invalid($field, 'map of numbers');
        }

        return $numbers;
    }

    /**
     * @return array<array-key, list<int|float>>
     */
    public function numberLists(string $field): array
    {
        $lists = $this->fields[$field] ?? null;

        if (! is_array($lists)) {
            throw $this->invalid($field, 'map of number lists');
        }

        $numberLists = [];

        foreach ($lists as $name => $values) {
            $numberLists[$name] = $this->numbers($field, $values);
        }

        return $numberLists;
    }

    /**
     * @template TEnum of BackedEnum
     *
     * @param  class-string<TEnum>  $enum
     * @return TEnum
     */
    public function enum(string $field, string $enum): BackedEnum
    {
        return $enum::tryFrom($this->string($field)) ?? throw $this->invalid($field, $enum);
    }

    /**
     * @template TEnum of BackedEnum
     *
     * @param  class-string<TEnum>  $enum
     * @return TEnum|null
     */
    public function nullableEnum(string $field, string $enum): ?BackedEnum
    {
        return $this->nullableString($field) === null ? null : $this->enum($field, $enum);
    }

    /**
     * @return list<int|float>
     */
    private function numbers(string $field, mixed $values): array
    {
        if (! is_array($values)) {
            throw $this->invalid($field, 'map of number lists');
        }

        $numbers = [];

        foreach ($values as $value) {
            $numbers[] = is_int($value) || is_float($value) ? $value : throw $this->invalid($field, 'map of number lists');
        }

        return $numbers;
    }

    private static function decode(Response $response, string $endpoint): mixed
    {
        try {
            return json_decode($response->body() ?: '[]', true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw UnexpectedResponseException::notJson($endpoint);
        }
    }

    private function invalid(string $field, string $expected): UnexpectedResponseException
    {
        return UnexpectedResponseException::invalidField($this->endpoint, $this->key, $field, $expected);
    }
}
