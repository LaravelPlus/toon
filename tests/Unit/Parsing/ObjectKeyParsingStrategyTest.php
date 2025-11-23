<?php

declare(strict_types=1);

use LaravelPlus\Toon\Parsing\Strategies\ObjectKeyParsingStrategy;

test('can parse any content', function () {
    $strategy = new ObjectKeyParsingStrategy();

    expect($strategy->canParse('user:'))->toBeTrue();
    expect($strategy->canParse('anything'))->toBeTrue();
});

test('parses object key with colon', function () {
    $strategy = new ObjectKeyParsingStrategy();
    $content = 'user:';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['key'])->toBe('user');
    expect($result['value'])->toBe([]);
    expect($result['shouldPush'])->toBeTrue();
});

test('parses object key without colon', function () {
    $strategy = new ObjectKeyParsingStrategy();
    $content = 'user';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['key'])->toBe('user');
    expect($result['shouldPush'])->toBeTrue();
});

test('handles key with spaces', function () {
    $strategy = new ObjectKeyParsingStrategy();
    $content = '  user  :';
    $allLines = [];
    $current = [];
    $indentStack = [];
    $stack = [];

    $result = $strategy->parse($content, $allLines, 0, $current, $indentStack, $stack);

    expect($result['key'])->toBe('user');
});

