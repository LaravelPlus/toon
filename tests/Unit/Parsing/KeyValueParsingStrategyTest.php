<?php

declare(strict_types=1);

use LaravelPlus\Toon\Exceptions\ToonDecodingException;
use LaravelPlus\Toon\Parsing\Strategies\KeyValueParsingStrategy;

test('can parse key-value format', function () {
    $strategy = new KeyValueParsingStrategy();

    expect($strategy->canParse('name: Alice'))->toBeTrue();
    expect($strategy->canParse('age: 30'))->toBeTrue();
});

test('cannot parse inline array format', function () {
    $strategy = new KeyValueParsingStrategy();

    expect($strategy->canParse('tags[3]: apple,banana'))->toBeFalse();
});

test('parses simple key-value', function () {
    $strategy = new KeyValueParsingStrategy();
    $content = 'name: Alice';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['key'])->toBe('name');
    expect($result['value'])->toBe('Alice');
});

test('parses key-value with number', function () {
    $strategy = new KeyValueParsingStrategy();
    $content = 'age: 30';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'])->toBe(30);
});

test('parses key-value with boolean', function () {
    $strategy = new KeyValueParsingStrategy();
    $content = 'active: true';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'])->toBe(true);
});

test('parses key-value with inline array in value', function () {
    $strategy = new KeyValueParsingStrategy();
    $content = 'tags: [3]: apple,banana,cherry';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'])->toBeArray();
    expect($result['value'])->toBe(['apple', 'banana', 'cherry']);
});

test('parses key-value with empty array', function () {
    $strategy = new KeyValueParsingStrategy();
    $content = 'tags: [0]:';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'])->toBe([]);
});

test('parses key-value with quoted string', function () {
    $strategy = new KeyValueParsingStrategy();
    $content = 'message: "hello, world"';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'])->toBe('hello, world');
});

test('throws exception for invalid format', function () {
    $strategy = new KeyValueParsingStrategy();
    $content = 'invalid format';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    expect(fn () => $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack))
        ->toThrow(ToonDecodingException::class);
});

