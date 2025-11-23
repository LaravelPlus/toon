<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Contracts;

/**
 * Interface for parsing strategies.
 */
interface ParsingStrategyInterface
{
    /**
     * Check if this strategy can handle the given content.
     *
     * @param  string  $content
     * @return bool
     */
    public function canParse(string $content): bool;

    /**
     * Parse the content and return parsed data.
     *
     * @param  string  $content
     * @param  array<string>  $allLines
     * @param  int  $currentIndent
     * @param  array<mixed>  $current
     * @param  array<int>  $indentStack
     * @param  array<array<mixed>>  $stack
     * @return array{key: string, value: mixed, shouldPush: bool}
     */
    public function parse(
        string $content,
        array $allLines,
        int $currentIndent,
        array &$current,
        array &$indentStack,
        array &$stack
    ): array;
}

