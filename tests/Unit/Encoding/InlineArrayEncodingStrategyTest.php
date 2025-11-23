<?php

declare(strict_types=1);

use LaravelPlus\Toon\Encoding\Strategies\InlineArrayEncodingStrategy;

test('can encode primitive array', function () {
    $strategy = new InlineArrayEncodingStrategy();

    expect($strategy->canEncode(['apple', 'banana']))->toBeTrue();
});

test('cannot encode non-array', function () {
    $strategy = new InlineArrayEncodingStrategy();

    expect($strategy->canEncode('string'))->toBeFalse();
});

test('cannot encode empty array', function () {
    $strategy = new InlineArrayEncodingStrategy();

    expect($strategy->canEncode([]))->toBeFalse();
});

test('cannot encode associative array', function () {
    $strategy = new InlineArrayEncodingStrategy();

    expect($strategy->canEncode(['key' => 'value']))->toBeFalse();
});

test('cannot encode array with nested arrays', function () {
    $strategy = new InlineArrayEncodingStrategy();

    expect($strategy->canEncode([['nested']]))->toBeFalse();
});

test('encodes string array', function () {
    $strategy = new InlineArrayEncodingStrategy();
    $array = ['apple', 'banana', 'cherry'];

    $result = $strategy->encode($array);

    expect($result)->toBe('[3]: apple,banana,cherry');
});

test('encodes number array', function () {
    $strategy = new InlineArrayEncodingStrategy();
    $array = [1, 2, 3];

    $result = $strategy->encode($array);

    expect($result)->toBe('[3]: 1,2,3');
});

test('encodes mixed primitive array', function () {
    $strategy = new InlineArrayEncodingStrategy();
    $array = ['apple', 42, true, false, null];

    $result = $strategy->encode($array);

    expect($result)->toContain('[5]');
    expect($result)->toContain('apple');
    expect($result)->toContain('42');
    expect($result)->toContain('true');
    expect($result)->toContain('false');
    expect($result)->toContain('null');
});

test('handles strings with special characters', function () {
    $strategy = new InlineArrayEncodingStrategy();
    $array = ['hello, world', 'test"value'];

    $result = $strategy->encode($array);

    expect($result)->toContain('"hello, world"');
    expect($result)->toContain('"test\\"value"');
});

