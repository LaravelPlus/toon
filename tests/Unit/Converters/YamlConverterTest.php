<?php

declare(strict_types=1);

use LaravelPlus\Toon\Converters\YamlConverter;

test('converts toon to yaml', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $yaml = YamlConverter::toYaml($toon);
    expect($yaml)->toBeString();
    expect($yaml)->toContain('users');
    expect($yaml)->toContain('Alice');
    expect($yaml)->toContain('Bob');
});

test('converts yaml to toon', function () {
    $yaml = <<<'YAML'
users:
  - id: 1
    name: Alice
  - id: 2
    name: Bob
YAML;

    $toon = YamlConverter::fromYaml($yaml);
    expect($toon)->toBeString();
    expect($toon)->toContain('users');
});

test('converts array to yaml', function () {
    $data = [
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
        ],
    ];

    $yaml = YamlConverter::arrayToYaml($data);
    expect($yaml)->toBeString();
    expect($yaml)->toContain('users');
    expect($yaml)->toContain('Alice');
});

test('converts yaml to array', function () {
    $yaml = <<<'YAML'
users:
  - id: 1
    name: Alice
  - id: 2
    name: Bob
YAML;

    $data = YamlConverter::yamlToArray($yaml);
    expect($data)->toBeArray();
    expect($data['users'])->toHaveCount(2);
    expect($data['users'][0]['id'])->toBe(1);
    expect($data['users'][0]['name'])->toBe('Alice');
});

test('handles yaml with inline option', function () {
    $data = [
        'key' => 'value',
        'nested' => ['a' => 1, 'b' => 2],
    ];

    $yaml = YamlConverter::arrayToYaml($data, inline: 1);
    expect($yaml)->toBeString();
    expect($yaml)->not->toBeEmpty();
});

test('handles yaml with custom indent', function () {
    $data = [
        'users' => [
            ['id' => 1, 'name' => 'Alice'],
        ],
    ];

    $yaml = YamlConverter::arrayToYaml($data, indent: 4);
    expect($yaml)->toBeString();
    expect($yaml)->toContain('users');
});

test('round-trip conversion preserves data', function () {
    $data = [
        'users' => [
            ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
            ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
        ],
        'tags' => ['php', 'laravel'],
    ];

    $yaml = YamlConverter::arrayToYaml($data);
    $decoded = YamlConverter::yamlToArray($yaml);

    expect($decoded)->toBe($data);
});

test('handles empty yaml', function () {
    $yaml = '';

    expect(fn () => YamlConverter::yamlToArray($yaml))->toThrow(InvalidArgumentException::class);
});

test('handles empty array to yaml', function () {
    $data = [];

    $yaml = YamlConverter::arrayToYaml($data);
    expect($yaml)->toBe("null\n");
});

test('handles nested structures', function () {
    $data = [
        'user' => [
            'name' => 'Alice',
            'profile' => [
                'bio' => 'Developer',
                'location' => 'NYC',
            ],
        ],
    ];

    $yaml = YamlConverter::arrayToYaml($data);
    $decoded = YamlConverter::yamlToArray($yaml);

    expect($decoded)->toBe($data);
});

test('handles invalid yaml', function () {
    $invalidYaml = 'invalid: yaml: content: [';

    expect(fn () => YamlConverter::yamlToArray($invalidYaml))->toThrow(InvalidArgumentException::class);
});

