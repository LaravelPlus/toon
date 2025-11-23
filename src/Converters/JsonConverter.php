<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Converters;

use LaravelPlus\Toon\Contracts\FormatConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Converter between TOON and JSON formats.
 */
final class JsonConverter implements FormatConverterInterface
{
    public function __construct(
        private readonly int $toJsonFlags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
        private readonly int $fromJsonDepth = 512,
        private readonly bool $fromJsonAssoc = true
    ) {
    }

    /**
     * Convert TOON to JSON.
     *
     * @param  int  $flags
     * @return string
     */
    public static function toJson(string $toon, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE): string
    {
        $converter = new self($flags);

        return $converter->toFormat($toon);
    }

    /**
     * Convert JSON to TOON.
     *
     * @param  int  $depth
     * @param  bool  $assoc
     * @return string
     */
    public static function fromJson(string $json, int $depth = 512, bool $assoc = true): string
    {
        $converter = new self(fromJsonDepth: $depth, fromJsonAssoc: $assoc);

        return $converter->fromFormat($json);
    }

    /**
     * Convert TOON to the target format.
     */
    #[\Override]
    public function toFormat(string $toon): string
    {
        $data = Toon::decode($toon);

        return json_encode($data, $this->toJsonFlags);
    }

    /**
     * Convert from the source format to TOON.
     */
    #[\Override]
    public function fromFormat(string $data): string
    {
        $decoded = json_decode($data, $this->fromJsonAssoc, $this->fromJsonDepth, JSON_THROW_ON_ERROR);

        if (! is_array($decoded)) {
            throw new \InvalidArgumentException('JSON must decode to an array');
        }

        return Toon::encode($decoded);
    }

    /**
     * Convert array to JSON.
     *
     * @param  array<mixed>  $data
     * @param  int  $flags
     * @return string
     */
    public static function arrayToJson(array $data, int $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE): string
    {
        return json_encode($data, $flags);
    }

    /**
     * Convert JSON to array.
     *
     * @param  int  $depth
     * @param  bool  $assoc
     * @return array<mixed>
     */
    public static function jsonToArray(string $json, int $depth = 512, bool $assoc = true): array
    {
        $data = json_decode($json, $assoc, $depth, JSON_THROW_ON_ERROR);

        if (! is_array($data)) {
            throw new \InvalidArgumentException('JSON must decode to an array');
        }

        return $data;
    }
}

