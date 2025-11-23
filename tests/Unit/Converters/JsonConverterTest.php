<?php

declare(strict_types=1);

use LaravelPlus\Toon\Converters\JsonConverter;

test('converts toon to json', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $json = JsonConverter::toJson($toon);
    $data = json_decode($json, true);

    expect($data)->toBeArray();
    expect($data['users'])->toHaveCount(2);
    expect($data['users'][0]['id'])->toBe(1);
    expect($data['users'][0]['name'])->toBe('Alice');
});

test('converts json to toon', function () {
    $json = json_encode([
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ],
    ]);

    $toon = JsonConverter::fromJson($json);
    expect($toon)->toBeString();
    expect($toon)->toContain('users');
    expect($toon)->toContain('Alice');
});

test('converts array to json', function () {
    $data = ['key' => 'value'];
    $json = JsonConverter::arrayToJson($data);

    expect($json)->toBeString();
    $decoded = json_decode($json, true);
    expect($decoded)->toBe($data);
});

test('converts json to array', function () {
    $json = json_encode(['key' => 'value']);
    $data = JsonConverter::jsonToArray($json);

    expect($data)->toBeArray();
    expect($data['key'])->toBe('value');
});

