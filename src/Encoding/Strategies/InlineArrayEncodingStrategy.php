<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Encoding\Strategies;

use LaravelPlus\Toon\Contracts\EncodingStrategyInterface;
use LaravelPlus\Toon\Encoding\Strategies\ScalarEncodingStrategy;

/**
 * Strategy for encoding inline arrays (primitive arrays).
 */
final class InlineArrayEncodingStrategy implements EncodingStrategyInterface
{
    private readonly ScalarEncodingStrategy $scalarStrategy;

    public function __construct()
    {
        $this->scalarStrategy = new ScalarEncodingStrategy();
    }

    /**
     * Check if this strategy can handle the given value.
     */
    #[\Override]
    public function canEncode(mixed $value): bool
    {
        if (! is_array($value) || empty($value)) {
            return false;
        }

        // Only handle indexed arrays (numeric keys starting from 0)
        if (! $this->isIndexedArray($value)) {
            return false;
        }

        return $this->isPrimitiveArray($value);
    }

    /**
     * Check if array is indexed (numeric keys starting from 0).
     *
     * @param  array<mixed>  $array
     */
    private function isIndexedArray(array $array): bool
    {
        return array_keys($array) === range(0, count($array) - 1);
    }

    /**
     * Encode the inline array to TOON format.
     */
    #[\Override]
    public function encode(mixed $value, int $depth = 0, int $maxDepth = 100): string
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Value must be an array');
        }

        $count = count($value);
        $values = array_map(fn ($v) => $this->scalarStrategy->encode($v), $value);

        return "[{$count}]: ".implode(',', $values);
    }

    /**
     * Check if array contains only primitive values.
     *
     * @param  array<mixed>  $array
     */
    private function isPrimitiveArray(array $array): bool
    {
        return array_all($array, fn ($value): bool => ! is_array($value) && ! is_object($value));
    }
}

