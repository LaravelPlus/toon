<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Llm;

use LaravelPlus\Toon\Contracts\LlmEncoderInterface;
use LaravelPlus\Toon\Exceptions\ToonEncodingException;
use LaravelPlus\Toon\Toon;
use LaravelPlus\Toon\Validation\ValidationChain;

/**
 * LLM-specific TOON encoder with validation helpers.
 */
final class ToonEncoder implements LlmEncoderInterface
{
    /**
     * Encode data for LLM prompts with validation.
     *
     * @param  array<mixed>  $data
     * @return string
     */
    #[\Override]
    public function encode(array $data): string
    {
        return Toon::encode($data);
    }

    /**
     * Encode data and return with metadata for validation.
     *
     * @param  array<mixed>  $data
     * @return array{toon: string, metadata: array{array_count: int, field_counts: array<string, int>}}
     */
    #[\Override]
    public function encodeWithMetadata(array $data): array
    {
        $toon = $this->encode($data);
        $metadata = self::extractMetadata($data);

        return [
            'toon' => $toon,
            'metadata' => $metadata,
        ];
    }

    /**
     * Extract metadata from data for validation.
     *
     * @param  array<mixed>  $data
     * @return array{array_count: int, field_counts: array<string, int>}
     */
    private static function extractMetadata(array $data): array
    {
        $arrayCount = 0;
        $fieldCounts = [];

        foreach ($data as $key => $value) {
            if (is_array($value) && self::isUniformObjectArray($value)) {
                $arrayCount = count($value);
                if (! empty($value)) {
                    $firstItem = reset($value);
                    if (is_array($firstItem)) {
                        $fieldCounts[(string) $key] = count($firstItem);
                    }
                }
            }
        }

        return [
            'array_count' => $arrayCount,
            'field_counts' => $fieldCounts,
        ];
    }

    /**
     * Check if array is a uniform array of objects.
     *
     * @param  array<mixed>  $array
     */
    private static function isUniformObjectArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }

        $firstItem = reset($array);
        if (! is_array($firstItem) || ! self::isAssociativeArray($firstItem)) {
            return false;
        }

        $firstKeys = array_keys($firstItem);
        sort($firstKeys);

        return array_all($array, function ($item) use ($firstKeys): bool {
            if (! is_array($item) || ! self::isAssociativeArray($item)) {
                return false;
            }

            $itemKeys = array_keys($item);
            sort($itemKeys);

            return $firstKeys === $itemKeys;
        });
    }

    /**
     * Check if array is associative.
     *
     * @param  array<mixed>  $array
     */
    private static function isAssociativeArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }

        return array_keys($array) !== range(0, count($array) - 1);
    }

    /**
     * Validate encoded TOON string.
     *
     * @return array{valid: bool, errors: array<string>}
     */
    #[\Override]
    public function validate(string $toon): array
    {
        $validationChain = new ValidationChain();

        return $validationChain->validate($toon);
    }
}

