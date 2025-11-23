<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Validation\Handlers;

use LaravelPlus\Toon\Contracts\ValidationHandlerInterface;

/**
 * Validator for field counts in tabular arrays.
 */
final class FieldCountValidator implements ValidationHandlerInterface
{
    private ?ValidationHandlerInterface $next = null;

    /**
     * Set the next handler in the chain.
     */
    #[\Override]
    public function setNext(ValidationHandlerInterface $handler): ValidationHandlerInterface
    {
        $this->next = $handler;

        return $handler;
    }

    /**
     * Handle validation.
     */
    #[\Override]
    public function handle(string $toon, array $errors = []): array
    {
        // Validate field counts in tabular arrays
        if (preg_match_all('/\[(\d+)\]\{([^}]+)\}:/', $toon, $matches, PREG_SET_ORDER)) {
            $lines = explode("\n", $toon);

            foreach ($matches as $match) {
                $fieldStr = $match[2];
                $fields = array_map('trim', explode(',', $fieldStr));
                $fieldCount = count($fields);

                // Find the line index
                $lineIndex = array_find_key($lines, fn ($line): bool => str_contains($line, $match[0]));
                $lineIndex = $lineIndex !== null ? (int) $lineIndex : -1;

                if ($lineIndex >= 0) {
                    // Check rows after the declaration
                    $currentIndent = $this->getIndentLevel($lines[$lineIndex]);
                    for ($i = $lineIndex + 1; $i < count($lines); $i++) {
                        $line = $lines[$i];
                        $indent = $this->getIndentLevel($line);

                        if ($indent <= $currentIndent) {
                            break;
                        }

                        $trimmed = trim($line);
                        if ($trimmed !== '' && ! str_contains($trimmed, ':')) {
                            // Parse CSV-like values, handling quoted strings with commas
                            $values = $this->parseCsvLine($trimmed);
                            if (count($values) !== $fieldCount) {
                                $errors[] = "Field count mismatch in row: expected {$fieldCount}, got ".count($values);
                            }
                        }
                    }
                }
            }
        }

        if ($this->next !== null) {
            return $this->next->handle($toon, $errors);
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Get indent level of a line.
     */
    private function getIndentLevel(string $line): int
    {
        $indent = 0;
        $len = strlen($line);
        $indentLen = 2; // INDENT = '  '

        while ($indent * $indentLen < $len && substr($line, $indent * $indentLen, $indentLen) === '  ') {
            $indent++;
        }

        return $indent;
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

