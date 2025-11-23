<?php

declare(strict_types=1);

use LaravelPlus\Toon\Encoding\EncodingStrategyFactory;
use LaravelPlus\Toon\Encoding\Strategies\ObjectEncodingStrategy;

test('can encode associative array', function () {
    $strategy = new ObjectEncodingStrategy();

    expect($strategy->canEncode(['key' => 'value']))->toBeTrue();
});

test('cannot encode non-array', function () {
    $strategy = new ObjectEncodingStrategy();

    expect($strategy->canEncode('string'))->toBeFalse();
});

test('cannot encode indexed array', function () {
    $strategy = new ObjectEncodingStrategy();

    expect($strategy->canEncode(['apple', 'banana']))->toBeFalse();
});

test('encodes simple object', function () {
    $strategy = new ObjectEncodingStrategy();
    $array = [
        'name' => 'Alice',
        'age' => 30,
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('name: Alice');
    expect($result)->toContain('age: 30');
});

test('encodes nested objects', function () {
    $strategy = new ObjectEncodingStrategy();
    $array = [
        'user' => [
            'name' => 'Alice',
            'profile' => [
                'bio' => 'Developer',
            ],
        ],
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('user:');
    expect($result)->toContain('name: Alice');
    expect($result)->toContain('profile:');
    expect($result)->toContain('bio: Developer');
});

test('encodes object with tabular array', function () {
    $strategy = new ObjectEncodingStrategy();
    $array = [
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ],
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('users[2]{id,name}');
});

test('encodes object with inline array', function () {
    $strategy = new ObjectEncodingStrategy();
    $array = [
        'tags' => ['php', 'laravel'],
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('tags:');
    expect($result)->toContain('[2]:');
});

test('handles special characters in keys', function () {
    $strategy = new ObjectEncodingStrategy();
    $array = [
        'key with spaces' => 'value',
        'key-with-dashes' => 'value',
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('"key with spaces"');
});

test('handles empty object', function () {
    $strategy = new ObjectEncodingStrategy();
    $array = [];

    $result = $strategy->encode($array);

    expect($result)->toBe('');
});

test('handles mixed value types', function () {
    $strategy = new ObjectEncodingStrategy();
    $array = [
        'string' => 'value',
        'number' => 42,
        'bool' => true,
        'null' => null,
    ];

    $result = $strategy->encode($array);

    expect($result)->toContain('string: value');
    expect($result)->toContain('number: 42');
    expect($result)->toContain('bool: true');
    expect($result)->toContain('null: null');
});

