<?php

declare(strict_types=1);

use LaravelPlus\Toon\Exceptions\ToonDecodingException;
use LaravelPlus\Toon\Parsing\Strategies\InlineArrayParsingStrategy;

test('can parse inline array format', function () {
    $strategy = new InlineArrayParsingStrategy();

    expect($strategy->canParse('tags[3]: apple,banana,cherry'))->toBeTrue();
});

test('cannot parse non-inline format', function () {
    $strategy = new InlineArrayParsingStrategy();

    expect($strategy->canParse('name: Alice'))->toBeFalse();
    expect($strategy->canParse('users[2]{id,name}:'))->toBeFalse();
});

test('parses inline array', function () {
    $strategy = new InlineArrayParsingStrategy();
    $content = 'tags[3]: apple,banana,cherry';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['key'])->toBe('tags');
    expect($result['value'])->toBeArray();
    expect($result['value'])->toHaveCount(3);
    expect($result['value'])->toBe(['apple', 'banana', 'cherry']);
});

test('parses inline array with numbers', function () {
    $strategy = new InlineArrayParsingStrategy();
    $content = 'numbers[3]: 1,2,3';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'])->toBe([1, 2, 3]);
});

test('parses inline array with mixed types', function () {
    $strategy = new InlineArrayParsingStrategy();
    $content = 'values[5]: apple,42,true,false,null';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'])->toBe(['apple', 42, true, false, null]);
});

test('parses inline array with quoted strings', function () {
    $strategy = new InlineArrayParsingStrategy();
    $content = 'tags[2]: "hello, world","test\\"value"';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'][0])->toBe('hello, world');
    expect($result['value'][1])->toBe('test"value');
});

test('throws exception for invalid format', function () {
    $strategy = new InlineArrayParsingStrategy();
    $content = 'invalid format';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    expect(fn () => $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack))
        ->toThrow(ToonDecodingException::class);
});

