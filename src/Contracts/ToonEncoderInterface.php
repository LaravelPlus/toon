<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for TOON encoding operations.
 */
interface ToonEncoderInterface
{
    /**
     * Encode data to TOON format.
     *
     * @param  array<mixed>  $data
     * @return string
     */
    public function encode(array $data): string;
}

