<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Parsing\Strategies;

use LaravelPlus\Toon\Contracts\ParsingStrategyInterface;
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

/**
 * Strategy for parsing key-value pairs.
 */
final class KeyValueParsingStrategy implements ParsingStrategyInterface
{
    /**
     * Check if this strategy can handle the given content.
     */
    #[\Override]
    public function canParse(string $content): bool
    {
        $inlineArrayStrategy = new InlineArrayParsingStrategy();

        // Match key-value pairs, including those with inline arrays in the value
        // Format: key: value or key: [N]: value1,value2
        return (bool) preg_match('/^[^:]+:\s*.+$/', $content) && ! $inlineArrayStrategy->canParse($content);
    }

    /**
     * Parse key-value pair.
     */
    #[\Override]
    public function parse(
        string $content,
        array $allLines,
        int $currentIndent,
        array &$current,
        array &$indentStack,
        array &$stack
    ): array {
        if (! preg_match('/^([^:]+):\s*(.+)$/', $content, $matches)) {
            throw new ToonDecodingException("Invalid key-value format: {$content}");
        }

        $key = trim($matches[1]);
        $value = trim($matches[2]);
        $parsedValue = $this->parseValue($value);

        return [
            'key' => $key,
            'value' => $parsedValue,
            'shouldPush' => false,
        ];
    }

    /**
     * Parse a value string.
     *
     * @return mixed
     */
    private function parseValue(string $value): mixed
    {
        $value = trim($value);

        // Check if value is an inline array format: [N]: value1,value2 or [0]: (empty array)
        if (preg_match('/^\[(\d+)\]:\s*(.*)$/', $value, $matches)) {
            $count = (int) $matches[1];
            $valuesStr = trim($matches[2]);
            
            // Empty array
            if ($count === 0 || $valuesStr === '') {
                return [];
            }
            
            $values = array_map('trim', explode(',', $valuesStr));
            $parsedValues = array_map(fn ($v) => $this->parseScalarValue($v), $values);

            return $parsedValues;
        }

        return $this->parseScalarValue($value);
    }

    /**
     * Parse a scalar value string.
     *
     * @return mixed
     */
    private function parseScalarValue(string $value): mixed
    {
        $value = trim($value);

        return match (true) {
            $value === 'true' => true,
            $value === 'false' => false,
            $value === 'null' => null,
            $value === '[]' => [],
            is_numeric($value) => str_contains($value, '.') ? (float) $value : (int) $value,
            preg_match('/^"(.*)"$/', $value, $matches) === 1 => str_replace(['\\"', '\\\\'], ['"', '\\'], $matches[1]),
            default => $value,
        };
    }
}

