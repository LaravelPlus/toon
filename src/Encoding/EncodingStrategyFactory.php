<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Encoding;

use LaravelPlus\Toon\Contracts\EncodingStrategyInterface;
use LaravelPlus\Toon\Encoding\Strategies\InlineArrayEncodingStrategy;
use LaravelPlus\Toon\Encoding\Strategies\ObjectEncodingStrategy;
use LaravelPlus\Toon\Encoding\Strategies\ScalarEncodingStrategy;
use LaravelPlus\Toon\Encoding\Strategies\TabularArrayEncodingStrategy;

/**
 * Factory for creating appropriate encoding strategies.
 */
final class EncodingStrategyFactory
{
    /**
     * Create appropriate encoding strategy for a value.
     *
     * @param  mixed  $value
     * @return EncodingStrategyInterface
     */
    public function create(mixed $value): EncodingStrategyInterface
    {
        if (is_array($value)) {
            return $this->createForArray($value);
        }

        return new ScalarEncodingStrategy();
    }

    /**
     * Create appropriate encoding strategy for an array.
     *
     * @param  array<mixed>  $array
     * @return EncodingStrategyInterface
     */
    public function createForArray(array $array): EncodingStrategyInterface
    {
        if (empty($array)) {
            return new InlineArrayEncodingStrategy();
        }

        // Try strategies in order of specificity
        $strategies = [
            new TabularArrayEncodingStrategy(),
            new InlineArrayEncodingStrategy(),
            new ObjectEncodingStrategy($this),
        ];

        foreach ($strategies as $strategy) {
            if ($strategy->canEncode($array)) {
                return $strategy;
            }
        }

        // Default to object encoding for mixed arrays
        return new ObjectEncodingStrategy($this);
    }
}

