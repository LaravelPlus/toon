<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for TOON decoding operations.
 */
interface ToonDecoderInterface
{
    /**
     * Decode TOON format to array.
     *
     * @return array<mixed>
     */
    public function decode(string $toon): array;
}

