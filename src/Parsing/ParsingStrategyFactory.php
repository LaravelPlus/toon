<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Parsing;

use LaravelPlus\Toon\Contracts\ParsingStrategyInterface;
use LaravelPlus\Toon\Parsing\Strategies\InlineArrayParsingStrategy;
use LaravelPlus\Toon\Parsing\Strategies\KeyValueParsingStrategy;
use LaravelPlus\Toon\Parsing\Strategies\ObjectKeyParsingStrategy;
use LaravelPlus\Toon\Parsing\Strategies\TabularArrayParsingStrategy;

/**
 * Factory for creating appropriate parsing strategies.
 */
final class ParsingStrategyFactory
{
    /**
     * Create appropriate parsing strategy for content.
     *
     * @param  string  $content
     * @return ParsingStrategyInterface
     */
    public function create(string $content): ParsingStrategyInterface
    {
        // Try strategies in order of specificity
        $strategies = [
            new TabularArrayParsingStrategy(),
            new InlineArrayParsingStrategy(),
            new KeyValueParsingStrategy(),
            new ObjectKeyParsingStrategy(), // Fallback
        ];

        foreach ($strategies as $strategy) {
            if ($strategy->canParse($content)) {
                return $strategy;
            }
        }

        // Should never reach here as ObjectKeyParsingStrategy always returns true
        return new ObjectKeyParsingStrategy();
    }
}

