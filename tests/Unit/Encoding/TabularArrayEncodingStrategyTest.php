<?php

declare(strict_types=1);

use LaravelPlus\Toon\Encoding\Strategies\TabularArrayEncodingStrategy;

test('can encode uniform object array', function () {
    $strategy = new TabularArrayEncodingStrategy();
    $array = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    expect($strategy->canEncode($array))->toBeTrue();
});

test('cannot encode non-array', function () {
    $strategy = new TabularArrayEncodingStrategy();

    expect($strategy->canEncode('string'))->toBeFalse();
});

test('cannot encode empty array', function () {
    $strategy = new TabularArrayEncodingStrategy();

    expect($strategy->canEncode([]))->toBeFalse();
});

test('cannot encode primitive array', function () {
    $strategy = new TabularArrayEncodingStrategy();

    expect($strategy->canEncode(['apple', 'banana']))->toBeFalse();
});

test('cannot encode non-uniform array', function () {
    $strategy = new TabularArrayEncodingStrategy();
    $array = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2], // Missing 'name' field
    ];

    expect($strategy->canEncode($array))->toBeFalse();
});

test('encodes tabular array', function () {
    $strategy = new TabularArrayEncodingStrategy();
    $array = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    $result = $strategy->encode($array, key: 'users');

    expect($result)->toContain('users[2]{id,name}');
    expect($result)->toContain('1,Alice');
    expect($result)->toContain('2,Bob');
});

test('encodes tabular array without key', function () {
    $strategy = new TabularArrayEncodingStrategy();
    $array = [
        ['id' => 1, 'name' => 'Alice'],
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('[1]{id,name}');
});

test('handles empty tabular array', function () {
    $strategy = new TabularArrayEncodingStrategy();
    $array = [];

    $result = $strategy->encode($array);

    expect($result)->toBe('');
});

test('sorts fields alphabetically', function () {
    $strategy = new TabularArrayEncodingStrategy();
    $array = [
        ['zebra' => 1, 'apple' => 2],
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('{apple,zebra}');
});

test('handles null values in tabular array', function () {
    $strategy = new TabularArrayEncodingStrategy();
    $array = [
        ['id' => 1, 'name' => null],
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('null');
});

