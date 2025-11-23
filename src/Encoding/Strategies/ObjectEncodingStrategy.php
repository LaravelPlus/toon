<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Encoding\Strategies;

use LaravelPlus\Toon\Contracts\EncodingStrategyInterface;
use LaravelPlus\Toon\Encoding\EncodingStrategyFactory;
use LaravelPlus\Toon\Encoding\Strategies\TabularArrayEncodingStrategy;

/**
 * Strategy for encoding object arrays (associative arrays).
 */
final class ObjectEncodingStrategy implements EncodingStrategyInterface
{
    private const string INDENT = '  ';

    public function __construct(
        private readonly EncodingStrategyFactory $strategyFactory = new EncodingStrategyFactory()
    ) {
    }

    /**
     * Check if this strategy can handle the given value.
     */
    #[\Override]
    public function canEncode(mixed $value): bool
    {
        if (! is_array($value)) {
            return false;
        }

        return $this->isAssociativeArray($value);
    }

    /**
     * Encode the object array to TOON format.
     */
    #[\Override]
    public function encode(mixed $value, int $depth = 0, int $maxDepth = 100): string
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Value must be an array');
        }

        $result = '';
        $indent = str_repeat(self::INDENT, $depth);
        $nextIndent = str_repeat(self::INDENT, $depth + 1);

        foreach ($value as $key => $item) {
            $keyStr = $this->encodeKey((string) $key);

            if (is_array($item)) {
                $strategy = $this->strategyFactory->createForArray($item);
                
                // Check if it's a tabular array - if so, pass key to include in declaration
                if ($strategy instanceof TabularArrayEncodingStrategy) {
                    $encoded = $strategy->encode($item, $depth, $maxDepth, $keyStr);
                    // Tabular arrays now include the key in the declaration, just add indent
                    $result .= "{$indent}{$encoded}\n";
                } else {
                    $encoded = $strategy->encode($item, $depth + 1, $maxDepth);
                    if (str_contains($encoded, "\n")) {
                        $result .= "{$indent}{$keyStr}:\n{$encoded}\n";
                    } else {
                        $result .= "{$indent}{$keyStr}: {$encoded}\n";
                    }
                }
            } else {
                // Convert objects to arrays recursively
                if (is_object($item)) {
                    $item = $this->objectToArray($item);
                    if (is_array($item)) {
                        $strategy = $this->strategyFactory->createForArray($item);
                        $encoded = $strategy->encode($item, $depth + 1, $maxDepth);
                        if (str_contains($encoded, "\n")) {
                            $result .= "{$indent}{$keyStr}:\n{$encoded}\n";
                        } else {
                            $result .= "{$indent}{$keyStr}: {$encoded}\n";
                        }
                        continue;
                    }
                }
                $scalarStrategy = new ScalarEncodingStrategy();
                $valueStr = $scalarStrategy->encode($item);
                $result .= "{$indent}{$keyStr}: {$valueStr}\n";
            }
        }

        return rtrim($result);
    }

    /**
     * Check if array is associative.
     *
     * @param  array<mixed>  $array
     */
    private function isAssociativeArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }

        return array_keys($array) !== range(0, count($array) - 1);
    }

    /**
     * Encode a key.
     */
    private function encodeKey(string $key): string
    {
        if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $key)) {
            return $key;
        }

        return '"'.str_replace(['\\', '"'], ['\\\\', '\\"'], $key).'"';
    }

    /**
     * Convert object to array recursively.
     *
     * @param  mixed  $value
     * @return mixed
     */
    private function objectToArray(mixed $value): mixed
    {
        if (is_object($value)) {
            // Handle DateTime objects
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d\TH:i:s.u\Z');
            }
            // Handle objects with toArray method
            if (method_exists($value, 'toArray')) {
                return $value->toArray();
            }
            // Handle objects with jsonSerialize
            if ($value instanceof \JsonSerializable) {
                return $value->jsonSerialize();
            }
            // Fallback to casting
            return (array) $value;
        }

        if (is_array($value)) {
            return array_map([$this, 'objectToArray'], $value);
        }

        return $value;
    }
}

