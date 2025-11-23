<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Parsing;

use LaravelPlus\Toon\Contracts\ParsingStrategyInterface;

/**
 * Abstract base class for parsing strategies using Template Method pattern.
 */
abstract class AbstractParsingStrategy implements ParsingStrategyInterface
{
    /**
     * Template method that defines the parsing algorithm structure.
     */
    #[\Override]
    final public function parse(
        string $content,
        array $allLines,
        int $currentIndent,
        array &$current,
        array &$indentStack,
        array &$stack
    ): array {
        $this->validateContent($content);

        return $this->doParse($content, $allLines, $currentIndent, $current, $indentStack, $stack);
    }

    /**
     * Validate the content before parsing.
     */
    protected function validateContent(string $content): void
    {
        // Default implementation - can be overridden
    }

    /**
     * Perform the actual parsing (to be implemented by subclasses).
     *
     * @param  string  $content
     * @param  array<string>  $allLines
     * @param  int  $currentIndent
     * @param  array<mixed>  $current
     * @param  array<int>  $indentStack
     * @param  array<array<mixed>>  $stack
     * @return array{key: string, value: mixed, shouldPush: bool}
     */
    abstract protected function doParse(
        string $content,
        array $allLines,
        int $currentIndent,
        array &$current,
        array &$indentStack,
        array &$stack
    ): array;
}

