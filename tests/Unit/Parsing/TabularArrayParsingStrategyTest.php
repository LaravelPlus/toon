<?php

declare(strict_types=1);

use LaravelPlus\Toon\Exceptions\ToonDecodingException;
use LaravelPlus\Toon\Parsing\Strategies\TabularArrayParsingStrategy;

test('can parse tabular array format', function () {
    $strategy = new TabularArrayParsingStrategy();

    expect($strategy->canParse('users[2]{id,name}:'))->toBeTrue();
});

test('cannot parse non-tabular format', function () {
    $strategy = new TabularArrayParsingStrategy();

    expect($strategy->canParse('name: Alice'))->toBeFalse();
    expect($strategy->canParse('tags[3]: apple,banana'))->toBeFalse();
});

test('parses tabular array', function () {
    $strategy = new TabularArrayParsingStrategy();
    $content = 'users[2]{id,name}:';
    $allLines = [
        'users[2]{id,name}:',
        '  1,Alice',
        '  2,Bob',
    ];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['key'])->toBe('users');
    expect($result['value'])->toBeArray();
    expect($result['value'])->toHaveCount(2);
    expect($result['value'][0]['id'])->toBe(1);
    expect($result['value'][0]['name'])->toBe('Alice');
});

test('parses tabular array with different value types', function () {
    $strategy = new TabularArrayParsingStrategy();
    $content = 'items[2]{id,active,price}:';
    $allLines = [
        'items[2]{id,active,price}:',
        '  1,true,10.5',
        '  2,false,20.0',
    ];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'][0]['id'])->toBe(1);
    expect($result['value'][0]['active'])->toBe(true);
    expect($result['value'][0]['price'])->toBe(10.5);
});

test('throws exception for invalid format', function () {
    $strategy = new TabularArrayParsingStrategy();
    $content = 'invalid format';
    $allLines = ['invalid format'];
    $current = [];
    $indentStack = [];
    $stack = [];

    expect(fn () => $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack))
        ->toThrow(ToonDecodingException::class);
});

test('throws exception for field count mismatch', function () {
    $strategy = new TabularArrayParsingStrategy();
    $content = 'users[1]{id,name}:';
    $allLines = [
        'users[1]{id,name}:',
        '  1', // Missing name field
    ];
    $current = [];
    $indentStack = [];
    $stack = [];

    expect(fn () => $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack))
        ->toThrow(ToonDecodingException::class);
});

test('handles quoted strings in tabular array', function () {
    $strategy = new TabularArrayParsingStrategy();
    $content = 'users[1]{id,name}:';
    $allLines = [
        'users[1]{id,name}:',
        '  1,"Alice, Smith"',
    ];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['value'][0]['name'])->toBe('Alice, Smith');
});

