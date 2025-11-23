<?php

declare(strict_types=1);

use LaravelPlus\Toon\Parsing\ParsingStrategyFactory;
use LaravelPlus\Toon\Parsing\Strategies\InlineArrayParsingStrategy;
use LaravelPlus\Toon\Parsing\Strategies\KeyValueParsingStrategy;
use LaravelPlus\Toon\Parsing\Strategies\ObjectKeyParsingStrategy;
use LaravelPlus\Toon\Parsing\Strategies\TabularArrayParsingStrategy;

test('creates tabular array strategy for tabular format', function () {
    $factory = new ParsingStrategyFactory();
    $content = 'users[2]{id,name}:';

    $strategy = $factory->create($content);

    expect($strategy)->toBeInstanceOf(TabularArrayParsingStrategy::class);
});

test('creates inline array strategy for inline format', function () {
    $factory = new ParsingStrategyFactory();
    $content = 'tags[3]: apple,banana,cherry';

    $strategy = $factory->create($content);

    expect($strategy)->toBeInstanceOf(InlineArrayParsingStrategy::class);
});

test('creates key-value strategy for key-value format', function () {
    $factory = new ParsingStrategyFactory();
    $content = 'name: Alice';

    $strategy = $factory->create($content);

    expect($strategy)->toBeInstanceOf(KeyValueParsingStrategy::class);
});

test('creates object key strategy as fallback', function () {
    $factory = new ParsingStrategyFactory();
    $content = 'user:';

    $strategy = $factory->create($content);

    expect($strategy)->toBeInstanceOf(ObjectKeyParsingStrategy::class);
});

