<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Abstract;

use LaravelPlus\Toon\Contracts\DatabaseConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Abstract base class for TOON converters.
 */
abstract class AbstractToonConverter implements DatabaseConverterInterface
{
    /**
     * Convert data array to TOON format.
     *
     * @param  array<mixed>  $data
     * @return string
     */
    protected function convertToToon(array $data): string
    {
        return Toon::encode($data);
    }

    /**
     * Convert to TOON format.
     */
    abstract public function toToon(): string;
}

