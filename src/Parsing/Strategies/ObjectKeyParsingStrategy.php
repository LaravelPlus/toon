<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Parsing\Strategies;

use LaravelPlus\Toon\Contracts\ParsingStrategyInterface;

/**
 * Strategy for parsing object keys (without value).
 */
final class ObjectKeyParsingStrategy implements ParsingStrategyInterface
{
    private const string INDENT = '  ';

    /**
     * Check if this strategy can handle the given content.
     */
    #[\Override]
    public function canParse(string $content): bool
    {
        // This is the fallback strategy for object keys
        return true;
    }

    /**
     * Parse object key (without value).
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
        $key = $this->parseObjectKey($content);

        return [
            'key' => $key,
            'value' => [],
            'shouldPush' => true,
        ];
    }

    /**
     * Parse object key (without value).
     */
    private function parseObjectKey(string $content): string
    {
        if (str_ends_with($content, ':')) {
            return trim(substr($content, 0, -1));
        }

        return trim($content);
    }
}

