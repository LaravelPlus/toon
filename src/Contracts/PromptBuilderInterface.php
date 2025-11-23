<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for building LLM prompts with TOON data.
 */
interface PromptBuilderInterface
{
    /**
     * Set system prompt.
     */
    public function system(string $prompt): self;

    /**
     * Set user prompt.
     */
    public function user(string $prompt): self;

    /**
     * Add data to include in TOON format.
     *
     * @param  array<mixed>  $data
     */
    public function withData(array $data): self;

    /**
     * Include TOON format instructions.
     */
    public function withInstructions(bool $include = true): self;

    /**
     * Build the complete prompt.
     */
    public function build(): string;

    /**
     * Build prompt for data analysis.
     */
    public function forAnalysis(string $question, array $data): string;

    /**
     * Build prompt for data transformation.
     */
    public function forTransformation(string $instructions, array $data): string;

    /**
     * Build prompt for data extraction.
     */
    public function forExtraction(string $question, array $data): string;
}

