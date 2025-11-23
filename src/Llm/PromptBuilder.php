<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Llm;

use LaravelPlus\Toon\Contracts\PromptBuilderInterface;
use LaravelPlus\Toon\Toon;

/**
 * Helper for constructing LLM prompts with TOON data.
 */
final class PromptBuilder implements PromptBuilderInterface
{
    private string $systemPrompt = '';

    private string $userPrompt = '';

    /** @var array<mixed> */
    private array $data = [];

    private bool $includeInstructions = true;

    /**
     * Set system prompt.
     */
    public function system(string $prompt): self
    {
        $this->systemPrompt = $prompt;

        return $this;
    }

    /**
     * Set user prompt.
     */
    public function user(string $prompt): self
    {
        $this->userPrompt = $prompt;

        return $this;
    }

    /**
     * Add data to include in TOON format.
     *
     * @param  array<mixed>  $data
     */
    public function withData(array $data): self
    {
        $this->data = array_merge($this->data, $data);

        return $this;
    }

    /**
     * Include TOON format instructions.
     */
    public function withInstructions(bool $include = true): self
    {
        $this->includeInstructions = $include;

        return $this;
    }

    /**
     * Build the complete prompt.
     */
    public function build(): string
    {
        $parts = [];

        if ($this->systemPrompt !== '') {
            $parts[] = "System: {$this->systemPrompt}";
        }

        if ($this->includeInstructions) {
            $parts[] = $this->getInstructions();
        }

        if (! empty($this->data)) {
            $toon = Toon::encode($this->data);
            if ($this->includeInstructions) {
                $parts[] = "Data (TOON format):\n{$toon}";
            } else {
                $parts[] = "Data:\n{$toon}";
            }
        }

        if ($this->userPrompt !== '') {
            $parts[] = "User: {$this->userPrompt}";
        }

        return implode("\n\n", $parts);
    }

    /**
     * Get TOON format instructions.
     */
    private function getInstructions(): string
    {
        return <<<'INSTRUCTIONS'
The data is provided in TOON (Token-Oriented Object Notation) format. TOON uses:
- Tabular arrays: `key[N]{field1,field2}:` followed by rows of comma-separated values
- Inline arrays: `key[N]: value1,value2`
- Objects: `key:` with indented nested properties
- Array length declarations `[N]` indicate the number of items
- Field headers `{fields}` declare the structure for tabular arrays

When responding, you can use TOON format for structured data.
INSTRUCTIONS;
    }

    /**
     * Build prompt for data analysis.
     */
    public function forAnalysis(string $question, array $data): string
    {
        return $this
            ->system('You are a data analyst. Analyze the provided data and answer questions about it.')
            ->user($question)
            ->withData($data)
            ->build();
    }

    /**
     * Build prompt for data transformation.
     */
    public function forTransformation(string $instructions, array $data): string
    {
        return $this
            ->system('You are a data transformation assistant. Transform the provided data according to the instructions.')
            ->user($instructions)
            ->withData($data)
            ->build();
    }

    /**
     * Build prompt for data extraction.
     */
    public function forExtraction(string $question, array $data): string
    {
        return $this
            ->system('You are a data extraction assistant. Extract specific information from the provided data.')
            ->user($question)
            ->withData($data)
            ->build();
    }
}

