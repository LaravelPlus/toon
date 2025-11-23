<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for LLM response decoding.
 */
interface LlmDecoderInterface
{
    /**
     * Decode LLM response from TOON format.
     *
     * @return array<mixed>
     */
    public function decode(string $toon): array;

    /**
     * Decode with validation.
     *
     * @return array{data: array<mixed>, valid: bool, errors: array<string>}
     */
    public function decodeWithValidation(string $toon): array;

    /**
     * Attempt to fix common TOON formatting issues.
     */
    public function fix(string $toon): string;
}

