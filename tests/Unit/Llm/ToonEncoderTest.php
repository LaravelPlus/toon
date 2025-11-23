<?php

declare(strict_types=1);

use LaravelPlus\Toon\Llm\ToonEncoder;

test('encodes data for llm', function () {
    $data = [
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ],
    ];

    $encoder = new ToonEncoder();
    $toon = $encoder->encode($data);
    expect($toon)->toBeString();
    expect($toon)->not->toBeEmpty();
});

test('encodes with metadata', function () {
    $data = [
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ],
    ];

    $encoder = new ToonEncoder();
    $result = $encoder->encodeWithMetadata($data);
    expect($result)->toHaveKeys(['toon', 'metadata']);
    expect($result['metadata'])->toHaveKeys(['array_count', 'field_counts']);
});

test('validates encoded toon', function () {
    $data = [
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ],
    ];

    $encoder = new ToonEncoder();
    $toon = $encoder->encode($data);
    $validation = $encoder->validate($toon);

    expect($validation['valid'])->toBeTrue();
    expect($validation['errors'])->toBeEmpty();
});

test('detects invalid toon', function () {
    $encoder = new ToonEncoder();
    $invalidToon = 'invalid toon format {[}';
    $validation = $encoder->validate($invalidToon);

    expect($validation['valid'])->toBeFalse();
    expect($validation['errors'])->not->toBeEmpty();
});

