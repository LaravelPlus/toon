<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Encoding;

use LaravelPlus\Toon\Contracts\EncodingStrategyInterface;
use LaravelPlus\Toon\Exceptions\ToonEncodingException;

/**
 * Abstract base class for encoding strategies using Template Method pattern.
 */
abstract class AbstractEncodingStrategy implements EncodingStrategyInterface
{
    /**
     * Template method that defines the encoding algorithm structure.
     */
    #[\Override]
    final public function encode(mixed $value, int $depth = 0, int $maxDepth = 100): string
    {
        $this->validateDepth($depth, $maxDepth);
        $this->validateValue($value);

        return $this->doEncode($value, $depth, $maxDepth);
    }

    /**
     * Validate depth to prevent infinite recursion.
     */
    protected function validateDepth(int $depth, int $maxDepth): void
    {
        if ($depth > $maxDepth) {
            throw new ToonEncodingException('Maximum depth exceeded');
        }
    }

    /**
     * Validate the value before encoding.
     */
    protected function validateValue(mixed $value): void
    {
        // Default implementation - can be overridden
    }

    /**
     * Perform the actual encoding (to be implemented by subclasses).
     *
     * @param  mixed  $value
     * @param  int  $depth
     * @param  int  $maxDepth
     * @return string
     */
    abstract protected function doEncode(mixed $value, int $depth, int $maxDepth): string;
}

