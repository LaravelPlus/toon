<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for LLM-specific TOON encoding.
 */
interface LlmEncoderInterface
{
    /**
     * Encode data for LLM prompts.
     *
     * @param  array<mixed>  $data
     * @return string
     */
    public function encode(array $data): string;

    /**
     * Encode data and return with metadata for validation.
     *
     * @param  array<mixed>  $data
     * @return array{toon: string, metadata: array{array_count: int, field_counts: array<string, int>}}
     */
    public function encodeWithMetadata(array $data): array;

    /**
     * Validate encoded TOON string.
     *
     * @return array{valid: bool, errors: array<string>}
     */
    public function validate(string $toon): array;
}

