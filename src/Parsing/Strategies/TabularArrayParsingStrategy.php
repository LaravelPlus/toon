<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Parsing\Strategies;

use LaravelPlus\Toon\Contracts\ParsingStrategyInterface;
use LaravelPlus\Toon\Exceptions\ToonDecodingException;

/**
 * Strategy for parsing tabular arrays.
 */
final class TabularArrayParsingStrategy implements ParsingStrategyInterface
{
    private const string INDENT = '  ';

    /**
     * Check if this strategy can handle the given content.
     */
    #[\Override]
    public function canParse(string $content): bool
    {
        return (bool) preg_match('/^[^:]+\[\d+\]\{[^}]+\}:$/', $content);
    }

    /**
     * Parse tabular array declaration and rows.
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
        if (! preg_match('/^([^:]+)\[(\d+)\]\{([^}]+)\}:$/', $content, $matches)) {
            throw new ToonDecodingException("Invalid tabular array format: {$content}");
        }

        $key = trim($matches[1]);
        $count = (int) $matches[2];
        $fields = array_map('trim', explode(',', $matches[3]));
        $fieldCount = count($fields);

        // Collect rows
        $rows = [];
        $lineIndex = -1;
        foreach ($allLines as $index => $line) {
            if (trim($line) === $content) {
                $lineIndex = $index;
                break;
            }
        }
        if ($lineIndex === -1) {
            throw new ToonDecodingException("Could not find line in content");
        }

        for ($i = $lineIndex + 1; $i < count($allLines); $i++) {
            $line = $allLines[$i];
            $indent = $this->getIndentLevel($line);

            if ($indent <= $currentIndent) {
                break;
            }

            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            // Parse CSV-like values, handling quoted strings with commas
            $values = $this->parseCsvLine($trimmed);
            if (count($values) !== $fieldCount) {
                throw new ToonDecodingException("Field count mismatch in row: expected {$fieldCount}, got ".count($values));
            }

            $rows[] = array_map('trim', $values);
        }

        $value = $this->buildTabularArray($fields, $rows);

        return [
            'key' => $key,
            'value' => $value,
            'shouldPush' => false,
        ];
    }

    /**
     * Build tabular array from fields and rows.
     *
     * @param  array<string>  $fields
     * @param  array<array<string>>  $rows
     * @return array<array<string, mixed>>
     */
    private function buildTabularArray(array $fields, array $rows): array
    {
        $result = [];

        foreach ($rows as $row) {
            $item = [];
            foreach ($fields as $index => $field) {
                $item[$field] = $this->parseValue($row[$index] ?? '');
            }
            $result[] = $item;
        }

        return $result;
    }

    /**
     * Get indent level of a line.
     */
    private function getIndentLevel(string $line): int
    {
        $indent = 0;
        $len = strlen($line);
        $indentLen = strlen(self::INDENT);

        while ($indent * $indentLen < $len && substr($line, $indent * $indentLen, $indentLen) === self::INDENT) {
            $indent++;
        }

        return $indent;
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
            preg_match('/^"(.*)"$/', $value, $matches) === 1 => str_replace(['\\"', '\\\\'], ['"', '\\'], $matches[1]),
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
                    // Escaped quote
                    $current .= '"';
                    $i++;
                } else {
                    // Toggle quote state
                    $inQuotes = ! $inQuotes;
                }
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

