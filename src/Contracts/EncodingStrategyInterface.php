<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for encoding strategies.
 */
interface EncodingStrategyInterface
{
    /**
     * Check if this strategy can handle the given value.
     *
     * @param  mixed  $value
     * @return bool
     */
    public function canEncode(mixed $value): bool;

    /**
     * Encode the value to TOON format.
     *
     * @param  mixed  $value
     * @param  int  $depth
     * @param  int  $maxDepth
     * @return string
     */
    public function encode(mixed $value, int $depth = 0, int $maxDepth = 100): string;
}

