<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Llm;

use LaravelPlus\Toon\Contracts\LlmDecoderInterface;
use LaravelPlus\Toon\Exceptions\ToonDecodingException;
use LaravelPlus\Toon\Toon;

/**
 * LLM response decoder with error handling and validation.
 */
final class ToonDecoder implements LlmDecoderInterface
{
    /**
     * Decode LLM response from TOON format.
     *
     * @return array<mixed>
     */
    #[\Override]
    public function decode(string $toon): array
    {
        try {
            return Toon::decode($toon);
        } catch (\Exception $e) {
            throw new ToonDecodingException('Failed to decode TOON: '.$e->getMessage(), 0, $e);
        }
    }

    /**
     * Decode with validation.
     *
     * @return array{data: array<mixed>, valid: bool, errors: array<string>}
     */
    #[\Override]
    public function decodeWithValidation(string $toon): array
    {
        $errors = [];
        $data = [];

        try {
            $data = Toon::decode($toon);
        } catch (\Exception $e) {
            $errors[] = 'Decoding failed: '.$e->getMessage();

            return [
                'data' => [],
                'valid' => false,
                'errors' => $errors,
            ];
        }

        // Validate array lengths
        $validation = $this->validateArrayLengths($toon);
        if (! $validation['valid']) {
            $errors = array_merge($errors, $validation['errors']);
        }

        // Validate field counts
        $fieldValidation = $this->validateFieldCounts($toon);
        if (! $fieldValidation['valid']) {
            $errors = array_merge($errors, $fieldValidation['errors']);
        }

        return [
            'data' => $data,
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Validate array length declarations.
     *
     * @return array{valid: bool, errors: array<string>}
     */
    private function validateArrayLengths(string $toon): array
    {
        $errors = [];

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
                $tableIndent = null;

                foreach ($lines as $lineNum => $line) {
                    if (str_contains($line, $match[0])) {
                        $inTable = true;
                        $tableIndent = strlen($line) - strlen(ltrim($line));
                        continue;
                    }

                    if ($inTable) {
                        $lineIndent = strlen($line) - strlen(ltrim($line));
                        $trimmed = trim($line);

                        if ($trimmed === '') {
                            continue;
                        }

                        // Check if we've moved to a different level
                        if ($tableIndent !== null && $lineIndent <= $tableIndent && $trimmed !== '') {
                            break;
                        }

                        // Count rows (non-empty lines that are part of the table)
                        if ($trimmed !== '' && ! str_contains($trimmed, ':')) {
                            $rowCount++;
                        }
                    }
                }

                if ($rowCount !== $declaredCount) {
                    $errors[] = "Array length mismatch for table: declared {$declaredCount}, found {$rowCount}";
                }
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Validate field counts in tabular arrays.
     *
     * @return array{valid: bool, errors: array<string>}
     */
    private function validateFieldCounts(string $toon): array
    {
        $errors = [];

        if (preg_match_all('/\[(\d+)\]\{([^}]+)\}:/', $toon, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $fieldStr = $match[2];
                $fields = array_map('trim', explode(',', $fieldStr));
                $expectedFieldCount = count($fields);

                // Validate rows
                $lines = explode("\n", $toon);
                $inTable = false;
                $tableIndent = null;
                $rowNum = 0;

                foreach ($lines as $line) {
                    if (str_contains($line, $match[0])) {
                        $inTable = true;
                        $tableIndent = strlen($line) - strlen(ltrim($line));
                        continue;
                    }

                    if ($inTable) {
                        $lineIndent = strlen($line) - strlen(ltrim($line));
                        $trimmed = trim($line);

                        if ($trimmed === '') {
                            continue;
                        }

                        // Check if we've moved to a different level
                        if ($tableIndent !== null && $lineIndent <= $tableIndent && $trimmed !== '') {
                            break;
                        }

                        // Validate row field count
                        if ($trimmed !== '' && ! str_contains($trimmed, ':')) {
                            $rowNum++;
                            $values = explode(',', $trimmed);
                            $actualFieldCount = count($values);

                            if ($actualFieldCount !== $expectedFieldCount) {
                                $errors[] = "Field count mismatch in row {$rowNum}: expected {$expectedFieldCount}, found {$actualFieldCount}";
                            }
                        }
                    }
                }
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Attempt to fix common TOON formatting issues.
     */
    #[\Override]
    public function fix(string $toon): string
    {
        // Remove extra whitespace
        $toon = preg_replace('/\n\s*\n\s*\n/', "\n\n", $toon);

        // Fix trailing commas in rows
        $toon = preg_replace('/,(\s*\n)/', '$1', $toon);

        // Fix missing colons after array declarations
        $toon = preg_replace('/\]\{([^}]+)\}(\s*\n)/', ']{$1}:\n', $toon);

        return trim($toon);
    }
}

