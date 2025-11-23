<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for format converters (JSON, XML, etc.).
 */
interface FormatConverterInterface
{
    /**
     * Convert TOON to the target format.
     *
     * @param  string  $toon
     * @return string
     */
    public function toFormat(string $toon): string;

    /**
     * Convert from the source format to TOON.
     *
     * @param  string  $data
     * @return string
     */
    public function fromFormat(string $data): string;
}

