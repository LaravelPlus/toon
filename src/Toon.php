<?php

declare(strict_types=1);

namespace LaravelPlus\Toon;

use LaravelPlus\Toon\Encoding\EncodingStrategyFactory;
use LaravelPlus\Toon\Exceptions\ToonEncodingException;
use LaravelPlus\Toon\Exceptions\ToonDecodingException;
use LaravelPlus\Toon\Parsing\ParsingStrategyFactory;

/**
 * Core TOON encoder and decoder.
 */
final class Toon
{
    private const string INDENT = '  ';

    /**
     * Encode data to TOON format.
     *
     * @param  array<mixed>  $data
     * @return string
     */
    public static function encode(array $data, int $maxDepth = 100): string
    {
        if (empty($data)) {
            return '';
        }

        // If root is a numeric array, wrap it in an object
        if (! self::isAssociativeArray($data)) {
            $data = ['data' => $data];
        }

        return self::encodeArray($data, 0, $maxDepth);
    }

    /**
     * Decode TOON format to array.
     *
     * @return array<mixed>
     */
    public static function decode(string $toon): array
    {
        if (trim($toon) === '') {
            return [];
        }

        $lines = self::normalizeLines($toon);
        $result = [];
        $stack = [&$result];
        $indentStack = [0];
        $lastWasTabularArray = false;
        $tabularArrayIndent = null;

        $factory = new ParsingStrategyFactory();

        foreach ($lines as $lineIndex => $line) {
            if (trim($line) === '') {
                continue;
            }

            $indent = self::getIndentLevel($line);
            $content = trim($line);

            // Check if this is a tabular array row (indented line, no colons, already processed)
            // This check must happen BEFORE we reset the flag
            if ($lastWasTabularArray && $indent > $tabularArrayIndent && ! str_contains($content, ':')) {
                // Skip this line - it's a row that was already processed by the tabular array parser
                continue;
            }

            // Reset tabular array flag after checking (but before processing this line)
            $lastWasTabularArray = false;
            $tabularArrayIndent = null;

            // Adjust stack to current indent level
            // Pop stack until we find the level that can contain this indent
            // We need to pop if current indent is less than the current level's expected child indent
            // If indent equals the expected child indent, we're at a direct child, so don't pop
            while (count($indentStack) > 1) {
                // Get the expected child indent of the current level (last element in indentStack)
                $currentLevelExpectedChildIndent = $indentStack[count($indentStack) - 1];
                if ($indent >= $currentLevelExpectedChildIndent) {
                    // Current indent is at or greater than current level's expected child indent
                    // This means we're at a direct child or deeper, so we're still in the current level
                    break;
                }
                // Current indent is less than current level's expected child indent
                // This means we've moved to a sibling or parent level, so pop
                array_pop($indentStack);
                array_pop($stack);
            }

            // Get current reference from stack for parsing strategy
            $stackIndex = count($stack) - 1;
            if ($stackIndex >= 0) {
                $currentForParsing = &$stack[$stackIndex];
            } else {
                $currentForParsing = &$result;
            }

            $strategy = $factory->create($content);
            // Pass current to parsing strategy - it receives it by reference but doesn't modify it
            $parsed = $strategy->parse($content, $lines, $indent, $currentForParsing, $indentStack, $stack);
            unset($currentForParsing); // Clear the temporary reference

            // Check if this was a tabular array declaration
            if (preg_match('/\[\d+\]\{[^}]+\}:$/', $content)) {
                $lastWasTabularArray = true;
                $tabularArrayIndent = $indent;
            }

            // Get fresh current reference right before using it
            // This is critical to ensure we have the correct reference after any stack modifications
            $stackIndex = count($stack) - 1;
            if ($stackIndex >= 0) {
                $current = &$stack[$stackIndex];
            } else {
                $current = &$result;
            }

            // Set the value first
            $key = $parsed['key'];
            $current[$key] = $parsed['value'];

            // If this key should push to the stack (nested object), do it after setting the value
            if ($parsed['shouldPush']) {
                // Ensure the value is an array (for nested objects)
                if (! is_array($current[$key])) {
                    $current[$key] = [];
                }
                // Push reference to nested array directly to stack
                // Critical: Access the array element directly to get a proper reference
                $stack[] = &$current[$key];
                // Expected child indent is current indent + 1 (one more level of '  ')
                $indentStack[] = $indent + 1;
            }
        }

        return $result;
    }

    /**
     * Encode a value to TOON format.
     *
     * @param  mixed  $value
     * @return string
     */
    private static function encodeValue(mixed $value, int $depth = 0, int $maxDepth = 100): string
    {
        if ($depth > $maxDepth) {
            throw new ToonEncodingException('Maximum depth exceeded');
        }

        $factory = new EncodingStrategyFactory();
        $strategy = $factory->create($value);

        return $strategy->encode($value, $depth, $maxDepth);
    }

    /**
     * Encode an array to TOON format.
     *
     * @param  array<mixed>  $array
     * @return string
     */
    private static function encodeArray(array $array, int $depth, int $maxDepth): string
    {
        if (empty($array)) {
            return '[]';
        }

        $factory = new EncodingStrategyFactory();
        $strategy = $factory->createForArray($array);

        return $strategy->encode($array, $depth, $maxDepth);
    }

    /**
     * Check if array is associative.
     *
     * @param  array<mixed>  $array
     */
    private static function isAssociativeArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }

        return array_keys($array) !== range(0, count($array) - 1);
    }

    /**
     * Normalize lines for parsing.
     *
     * @return array<string>
     */
    private static function normalizeLines(string $toon): array
    {
        return explode("\n", str_replace(["\r\n", "\r"], "\n", $toon));
    }

    /**
     * Get indent level of a line.
     */
    private static function getIndentLevel(string $line): int
    {
        $indent = 0;
        $len = strlen($line);
        $indentLen = strlen(self::INDENT);

        while ($indent * $indentLen < $len && substr($line, $indent * $indentLen, $indentLen) === self::INDENT) {
            $indent++;
        }

        return $indent;
    }

}

