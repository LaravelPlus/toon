<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Validation\Handlers;

use LaravelPlus\Toon\Contracts\ValidationHandlerInterface;

/**
 * Validator for array length declarations.
 */
final class ArrayLengthValidator implements ValidationHandlerInterface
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
        // Validate array length declarations
        if (preg_match_all('/\[(\d+)\]\{([^}]+)\}:/', $toon, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $declaredCount = (int) $match[1];
                $fieldStr = $match[2];
                $fields = array_map('trim', explode(',', $fieldStr));
                $fieldCount = count($fields);

                // Count actual rows
                $lines = explode("\n", $toon);
                $rowCount = 0;
                $inTable = false;
                $declarationIndent = 0;
                foreach ($lines as $line) {
                    if (str_contains($line, $match[0])) {
                        $inTable = true;
                        $declarationIndent = $this->getIndentLevel($line);
                        continue;
                    }
                    if ($inTable) {
                        $lineIndent = $this->getIndentLevel($line);
                        $trimmed = trim($line);
                        if ($trimmed === '') {
                            continue;
                        }
                        // If indent is less than or equal to declaration, we're out of the table
                        if ($lineIndent <= $declarationIndent) {
                            break;
                        }
                        // If line has a colon, it's a new key, so we're out of the table
                        if (str_contains($trimmed, ':')) {
                            break;
                        }
                        // This is a data row
                        $rowCount++;
                    }
                }

                if ($rowCount !== $declaredCount) {
                    $errors[] = "Array length mismatch: declared {$declaredCount}, found {$rowCount}";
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
}

