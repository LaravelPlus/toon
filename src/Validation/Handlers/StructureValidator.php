<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Validation\Handlers;

use LaravelPlus\Toon\Contracts\ValidationHandlerInterface;

/**
 * Validator for overall TOON structure.
 */
final class StructureValidator implements ValidationHandlerInterface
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
        // Validate overall structure
        $lines = explode("\n", $toon);
        $indentStack = [0];

        foreach ($lines as $lineNum => $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            $indent = $this->getIndentLevel($line);

            // Check for invalid indent jumps
            if (count($indentStack) > 0) {
                $expectedIndent = $indentStack[count($indentStack) - 1];
                // Allow exactly expectedIndent or expectedIndent + 2 (one level deeper)
                if ($indent > $expectedIndent && $indent !== $expectedIndent + 2) {
                    $errors[] = "Invalid indent jump at line ".($lineNum + 1).": expected {$expectedIndent} or ".($expectedIndent + 2).", got {$indent}";
                }
            }

            // Update indent stack
            while (count($indentStack) > 1 && $indent <= $indentStack[count($indentStack) - 2]) {
                array_pop($indentStack);
            }

            if (str_ends_with($trimmed, ':')) {
                $indentStack[] = $indent + 2;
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

