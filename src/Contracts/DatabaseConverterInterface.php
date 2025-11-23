<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for database to TOON converters.
 */
interface DatabaseConverterInterface
{
    /**
     * Convert to TOON format.
     */
    public function toToon(): string;
}

