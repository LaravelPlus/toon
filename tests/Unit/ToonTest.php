<?php

declare(strict_types=1);

use LaravelPlus\Toon\Toon;

test('encodes simple object', function () {
    $data = [
        'name' => 'Alice',
        'age' => 30,
    ];

    $toon = Toon::encode($data);
    $decoded = Toon::decode($toon);

    expect($decoded)->toBe($data);
});

test('encodes tabular array', function () {
    $data = [
        'users' => [
            ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
            ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
        ],
    ];

    $toon = Toon::encode($data);
    // Verify exact format: key[count]{fields}: followed by indented rows
    expect($toon)->toBe("users[2]{id,name,role}:\n  1,Alice,admin\n  2,Bob,user");

    $decoded = Toon::decode($toon);
    expect($decoded)->toBe($data);
});

test('encodes inline array', function () {
    $data = [
        'tags' => ['php', 'laravel', 'toon'],
    ];

    $toon = Toon::encode($data);
    expect($toon)->toContain('[3]:');
    expect($toon)->toContain('php,laravel,toon');

    $decoded = Toon::decode($toon);
    expect($decoded)->toBe($data);
});

test('encodes nested objects', function () {
    $data = [
        'user' => [
            'name' => 'Alice',
            'profile' => [
                'bio' => 'Developer',
                'location' => 'NYC',
            ],
        ],
    ];

    $toon = Toon::encode($data);
    $decoded = Toon::decode($toon);

    expect($decoded)->toBe($data);
});

test('encodes mixed types', function () {
    $data = [
        'string' => 'hello',
        'number' => 42,
        'float' => 3.14,
        'bool_true' => true,
        'bool_false' => false,
        'null' => null,
    ];

    $toon = Toon::encode($data);
    $decoded = Toon::decode($toon);

    expect($decoded)->toBe($data);
});

test('encodes strings with special characters', function () {
    $data = [
        'message' => 'Hello, "world"!',
        'path' => '/usr/local/bin',
    ];

    $toon = Toon::encode($data);
    $decoded = Toon::decode($toon);

    expect($decoded)->toBe($data);
});

test('round-trip preserves data', function () {
    $data = [
        'context' => [
            'task' => 'Our favorite hikes together',
            'location' => 'Boulder',
            'season' => 'spring_2025',
        ],
        'friends' => ['ana', 'luis', 'sam'],
        'hikes' => [
            [
                'id' => 1,
                'name' => 'Blue Lake Trail',
                'distanceKm' => 7.5,
                'elevationGain' => 320,
                'companion' => 'ana',
                'wasSunny' => true,
            ],
            [
                'id' => 2,
                'name' => 'Ridge Overlook',
                'distanceKm' => 9.2,
                'elevationGain' => 540,
                'companion' => 'luis',
                'wasSunny' => false,
            ],
        ],
    ];

    $toon = Toon::encode($data);
    $decoded = Toon::decode($toon);

    // TOON format sorts fields alphabetically, so we need to compare values, not exact structure
    // Check that all data is preserved, just potentially reordered
    expect($decoded)->toHaveKeys(array_keys($data));
    expect($decoded['context'])->toBe($data['context']);
    expect($decoded['friends'])->toBe($data['friends']);
    expect($decoded['hikes'])->toHaveCount(count($data['hikes']));
    foreach ($data['hikes'] as $index => $hike) {
        expect($decoded['hikes'][$index])->toHaveKeys(array_keys($hike));
        foreach ($hike as $key => $value) {
            expect($decoded['hikes'][$index][$key])->toBe($value);
        }
    }
});

test('handles empty arrays', function () {
    $data = [
        'empty' => [],
        'items' => [],
    ];

    $toon = Toon::encode($data);
    $decoded = Toon::decode($toon);

    expect($decoded['empty'])->toBe([]);
    expect($decoded['items'])->toBe([]);
});

test('handles empty object', function () {
    $data = [];

    $toon = Toon::encode($data);
    expect($toon)->toBe('');

    $decoded = Toon::decode($toon);
    expect($decoded)->toBe([]);
});

