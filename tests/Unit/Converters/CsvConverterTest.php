<?php

declare(strict_types=1);

use LaravelPlus\Toon\Converters\CsvConverter;

test('converts toon to csv', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $csv = CsvConverter::toCsv($toon);
    expect($csv)->toBeString();
    expect($csv)->toContain('id,name');
    expect($csv)->toContain('1,Alice');
    expect($csv)->toContain('2,Bob');
});

test('converts csv to toon', function () {
    $csv = "id,name\n1,Alice\n2,Bob";

    $toon = CsvConverter::fromCsv($csv);
    expect($toon)->toBeString();
    expect($toon)->toContain('data');
    expect($toon)->toContain('Alice');
});

test('converts array to csv', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    $csv = CsvConverter::arrayToCsv($data);
    expect($csv)->toBeString();
    expect($csv)->toContain('id,name');
    expect($csv)->toContain('1,Alice');
    expect($csv)->toContain('2,Bob');
});

test('converts csv to array', function () {
    $csv = "id,name\n1,Alice\n2,Bob";

    $data = CsvConverter::csvToArray($csv);
    expect($data)->toBeArray();
    expect($data)->toHaveCount(2);
    expect($data[0]['id'])->toBe('1');
    expect($data[0]['name'])->toBe('Alice');
});

test('handles csv without headers', function () {
    $csv = "1,Alice\n2,Bob";

    $data = CsvConverter::csvToArray($csv);
    expect($data)->toBeArray();
    expect($data)->toHaveCount(2);
});

test('handles csv with custom delimiter', function () {
    $csv = "id;name\n1;Alice\n2;Bob";

    $data = CsvConverter::csvToArray($csv, delimiter: ';');
    expect($data)->toBeArray();
    expect($data[0]['id'])->toBe('1');
    expect($data[0]['name'])->toBe('Alice');
});

test('converts toon to csv without headers', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $csv = CsvConverter::toCsv($toon, includeHeaders: false);
    expect($csv)->toBeString();
    expect($csv)->not->toContain('id,name');
    expect($csv)->toContain('1,Alice');
});

test('handles empty csv', function () {
    $csv = '';

    $data = CsvConverter::csvToArray($csv);
    expect($data)->toBe([]);
});

test('handles empty array to csv', function () {
    $data = [];

    $csv = CsvConverter::arrayToCsv($data);
    expect($csv)->toBe('');
});

test('handles csv with special characters', function () {
    $csv = "id,name\n1,\"Alice, Smith\"\n2,Bob";

    $data = CsvConverter::csvToArray($csv);
    expect($data)->toBeArray();
    expect($data[0]['name'])->toBe('Alice, Smith');
});

test('round-trip conversion preserves data', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
        ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
    ];

    $csv = CsvConverter::arrayToCsv($data);
    $decoded = CsvConverter::csvToArray($csv);

    expect($decoded)->toHaveCount(2);
    expect($decoded[0]['id'])->toBe('1');
    expect($decoded[0]['name'])->toBe('Alice');
    expect($decoded[1]['id'])->toBe('2');
    expect($decoded[1]['name'])->toBe('Bob');
});

test('handles simple list array', function () {
    $data = ['apple', 'banana', 'cherry'];

    $csv = CsvConverter::arrayToCsv($data);
    expect($csv)->toContain('value');
    expect($csv)->toContain('apple');
    expect($csv)->toContain('banana');
});

test('handles mixed structure array', function () {
    $data = [
        'key1' => 'value1',
        'key2' => 'value2',
    ];

    $csv = CsvConverter::arrayToCsv($data);
    expect($csv)->toBeString();
    expect($csv)->not->toBeEmpty();
});

