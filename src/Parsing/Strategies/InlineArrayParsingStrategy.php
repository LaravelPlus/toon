<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Parsing\Strategies;

use LaravelPlus\Toon\Contracts\ParsingStrategyInterface;
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

/**
 * Strategy for parsing inline arrays.
 */
final class InlineArrayParsingStrategy implements ParsingStrategyInterface
{
    /**
     * Check if this strategy can handle the given content.
     */
    #[\Override]
    public function canParse(string $content): bool
    {
        return (bool) preg_match('/^[^:]+\[\d+\]:\s*.+$/', $content);
    }

    /**
     * Parse inline array.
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
        if (! preg_match('/^([^:]+)\[(\d+)\]:\s*(.+)$/', $content, $matches)) {
            throw new ToonDecodingException("Invalid inline array format: {$content}");
        }

        $key = trim($matches[1]);
        $count = (int) $matches[2];
        $valuesStr = trim($matches[3]);
        // Parse CSV-like values, handling quoted strings with commas
        $values = $this->parseCsvLine($valuesStr);
        $parsedValues = array_map(fn ($v) => $this->parseValue(trim($v)), $values);

        return [
            'key' => $key,
            'value' => $parsedValues,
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

        return match (true) {
            $value === 'true' => true,
            $value === 'false' => false,
            $value === 'null' => null,
            $value === '[]' => [],
            is_numeric($value) => str_contains($value, '.') ? (float) $value : (int) $value,
            preg_match('/^"(.*)"$/', $value, $matches) === 1 => str_replace(['\\"', '\\\\', '\\n', '\\r'], ['"', '\\', "\n", "\r"], $matches[1]),
            default => $value,
        };
    }

    /**
     * Parse a CSV-like line, handling quoted strings with commas.
     *
     * @param  string  $line
     * @return array<string>
     */
    private function parseCsvLine(string $line): array
    {
        $values = [];
        $current = '';
        $inQuotes = false;
        $len = strlen($line);

        for ($i = 0; $i < $len; $i++) {
            $char = $line[$i];

            if ($char === '"') {
                if ($inQuotes && $i + 1 < $len && $line[$i + 1] === '"') {
                    // Escaped quote (double quote)
                    $current .= '"';
                    $i++;
                } elseif ($inQuotes && $i + 1 < $len && $line[$i + 1] === '\\') {
                    // Escaped quote with backslash (\" pattern)
                    $current .= '"';
                    $i++; // Skip the backslash
                } else {
                    // Toggle quote state
                    $inQuotes = ! $inQuotes;
                }
            } elseif ($char === '\\' && $inQuotes && $i + 1 < $len && $line[$i + 1] === '"') {
                // Backslash-escaped quote inside quotes
                $current .= '"';
                $i++; // Skip the quote
            } elseif ($char === ',' && ! $inQuotes) {
                // Field separator
                $values[] = $current;
                $current = '';
            } else {
                $current .= $char;
            }
        }

        // Add the last field
        $values[] = $current;

        return $values;
    }
}

