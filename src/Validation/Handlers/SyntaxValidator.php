<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Validation\Handlers;

use LaravelPlus\Toon\Contracts\ValidationHandlerInterface;
use LaravelPlus\Toon\Toon;

/**
 * Validator for TOON syntax.
 */
final class SyntaxValidator implements ValidationHandlerInterface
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
        // Check for basic syntax issues first
        if (trim($toon) === '') {
            // Empty toon is valid
            if ($this->next !== null) {
                return $this->next->handle($toon, $errors);
            }
            return [
                'valid' => true,
                'errors' => [],
            ];
        }

        // Check for obviously invalid patterns - mismatched brackets, invalid nesting
        // Pattern like {[} or [{} are invalid
        if (preg_match('/\{[^}]*\[/', $toon) || preg_match('/\[[^\]]*\{/', $toon)) {
            $errors[] = 'Decoding failed: Invalid bracket nesting';
        }

        try {
            $decoded = Toon::decode($toon);
            if (! is_array($decoded)) {
                $errors[] = 'Decoded value is not an array';
            } else {
                // Check if the decoded result looks invalid
                // This catches cases where invalid syntax was parsed as a key with empty value
                if (preg_match('/[{}[\]]/', $toon) && !preg_match('/^[^:]+:\s*$/', trim($toon))) {
                    // Has brackets but doesn't look like a simple key with colon
                    // Check if it decoded to a single key with empty value (likely invalid)
                    if (count($decoded) === 1) {
                        $firstKey = array_key_first($decoded);
                        $firstValue = $decoded[$firstKey];
                        // If the key contains the original toon string or has invalid bracket patterns, it's probably wrong
                        if (is_array($firstValue) && empty($firstValue)) {
                            // Check if key contains invalid bracket patterns like {[ or [{
                            // Also check if the key is the entire toon string (which means it was parsed as a single key)
                            if (strpos($firstKey, '{[') !== false || strpos($firstKey, '[{') !== false ||
                                preg_match('/\{[^}]*\[/', $firstKey) || preg_match('/\[[^\]]*\{/', $firstKey) ||
                                ($firstKey === trim($toon) && preg_match('/[{}[\]]/', $firstKey))) {
                                $errors[] = 'Decoding failed: Invalid syntax detected';
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            $errors[] = 'Decoding failed: '.$e->getMessage();
            // If decoding fails, we know it's invalid, so return early
            if ($this->next !== null) {
                return $this->next->handle($toon, $errors);
            }
            return [
                'valid' => false,
                'errors' => $errors,
            ];
        }

        if ($this->next !== null) {
            return $this->next->handle($toon, $errors);
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }
}

