<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Encoding\Strategies;

use LaravelPlus\Toon\Contracts\EncodingStrategyInterface;
use LaravelPlus\Toon\Exceptions\ToonEncodingException;

/**
 * Strategy for encoding scalar values.
 */
final class ScalarEncodingStrategy implements EncodingStrategyInterface
{
    /**
     * Check if this strategy can handle the given value.
     */
    #[\Override]
    public function canEncode(mixed $value): bool
    {
        return ! is_array($value);
    }

    /**
     * Encode the scalar value to TOON format.
     */
    #[\Override]
    public function encode(mixed $value, int $depth = 0, int $maxDepth = 100): string
    {
        return match (true) {
            $value === null => 'null',
            is_bool($value) => $value ? 'true' : 'false',
            is_int($value), is_float($value) => (string) $value,
            is_string($value) => $this->encodeString($value),
            default => throw new ToonEncodingException('Unsupported value type: '.gettype($value)),
        };
    }

    /**
     * Encode a string value.
     */
    private function encodeString(string $value): string
    {
        if ($this->needsQuoting($value)) {
            // Escape backslashes first, then quotes, then escape newlines
            $escaped = str_replace(['\\', '"', "\n", "\r"], ['\\\\', '\\"', '\\n', '\\r'], $value);
            return '"'.$escaped.'"';
        }

        return $value;
    }

    /**
     * Check if string needs quoting.
     */
    private function needsQuoting(string $value): bool
    {
        if ($value === '') {
            return true;
        }

        $specialValues = ['true', 'false', 'null', '[]'];
        if (in_array(strtolower($value), $specialValues, true)) {
            return true;
        }

        if (preg_match('/[,\[\]{}:"]/', $value)) {
            return true;
        }

        if (preg_match('/^\s|\s$|\n|\r/', $value)) {
            return true;
        }

        return false;
    }
}

