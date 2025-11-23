<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Encoding\Strategies;

use LaravelPlus\Toon\Contracts\EncodingStrategyInterface;
use LaravelPlus\Toon\Encoding\Strategies\ScalarEncodingStrategy;

/**
 * Strategy for encoding tabular arrays (uniform object arrays).
 */
final class TabularArrayEncodingStrategy implements EncodingStrategyInterface
{
    private const string INDENT = '  ';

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

        return $this->isUniformObjectArray($value);
    }

    /**
     * Encode the tabular array to TOON format.
     * 
     * @param  mixed  $value
     * @param  int  $depth
     * @param  int  $maxDepth
     * @param  string|null  $key Optional key name to include in declaration
     * @return string
     */
    #[\Override]
    public function encode(mixed $value, int $depth = 0, int $maxDepth = 100, ?string $key = null): string
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Value must be an array');
        }

        if (empty($value)) {
            return '';
        }

        $count = count($value);
        $firstItem = reset($value);
        $fields = array_keys($firstItem);
        sort($fields);

        $fieldStr = implode(',', $fields);
        $dataIndent = str_repeat(self::INDENT, $depth + 1);

        // If key is provided, include it in the declaration line
        $declaration = $key !== null 
            ? "{$key}[{$count}]{{$fieldStr}}:\n"
            : "[{$count}]{{$fieldStr}}:\n";

        $result = $declaration;

        foreach ($value as $item) {
            $values = [];
            foreach ($fields as $field) {
                $fieldValue = $item[$field] ?? null;
                $values[] = $this->scalarStrategy->encode($fieldValue);
            }
            $result .= $dataIndent.implode(',', $values)."\n";
        }

        return rtrim($result);
    }

    /**
     * Check if array is a uniform array of objects.
     *
     * @param  array<mixed>  $array
     */
    private function isUniformObjectArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }

        $firstItem = reset($array);
        if (! is_array($firstItem) || ! $this->isAssociativeArray($firstItem)) {
            return false;
        }

        $firstKeys = array_keys($firstItem);
        sort($firstKeys);

        // Check that all items have the same structure and all values are scalars
        return array_all($array, function ($item) use ($firstKeys): bool {
            if (! is_array($item) || ! $this->isAssociativeArray($item)) {
                return false;
            }

            $itemKeys = array_keys($item);
            sort($itemKeys);

            if ($firstKeys !== $itemKeys) {
                return false;
            }

            // Check that all values are scalars (no nested arrays/objects)
            foreach ($item as $value) {
                if (is_array($value) || is_object($value)) {
                    return false;
                }
            }

            return true;
        });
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
}

