<?php

declare(strict_types=1);

use LaravelPlus\Toon\Converters\XlsxConverter;

test('converts toon to xlsx', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $xlsx = XlsxConverter::toXlsx($toon);
    expect($xlsx)->toBeString();
    expect($xlsx)->not->toBeEmpty();
    
    // Should be base64 encoded
    $decoded = base64_decode($xlsx, true);
    expect($decoded)->not->toBeFalse();
});

test('converts xlsx to toon', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    $xlsxBase64 = XlsxConverter::arrayToXlsx($data);
    $toon = XlsxConverter::fromXlsx($xlsxBase64);
    
    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts array to xlsx', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    $xlsx = XlsxConverter::arrayToXlsx($data);
    expect($xlsx)->toBeString();
    
    $decoded = base64_decode($xlsx, true);
    expect($decoded)->not->toBeFalse();
});

test('converts xlsx to array', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    $xlsxBase64 = XlsxConverter::arrayToXlsx($data);
    $decoded = XlsxConverter::xlsxToArray($xlsxBase64);
    
    expect($decoded)->toBeArray();
    expect($decoded)->toHaveCount(2);
    expect($decoded[0]['id'])->toBe('1');
    expect($decoded[0]['name'])->toBe('Alice');
});

test('handles xlsx without headers', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    $xlsx = XlsxConverter::arrayToXlsx($data, includeHeaders: false);
    expect($xlsx)->toBeString();
    
    $decoded = XlsxConverter::xlsxToArray($xlsx);
    expect($decoded)->toBeArray();
});

test('handles xlsx with custom sheet name', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice'],
    ];

    $xlsx = XlsxConverter::arrayToXlsx($data, sheetName: 'Users');
    expect($xlsx)->toBeString();
    
    $decoded = XlsxConverter::xlsxToArray($xlsx, sheetName: 'Users');
    expect($decoded)->toBeArray();
});

test('handles empty array to xlsx', function () {
    $data = [];

    $xlsx = XlsxConverter::arrayToXlsx($data);
    expect($xlsx)->toBeString();
    
    $decoded = base64_decode($xlsx, true);
    expect($decoded)->not->toBeFalse();
});

test('round-trip conversion preserves data', function () {
    $data = [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
        ['id' => 2, 'name' => 'Bob', 'role' => 'user'],
    ];

    $xlsx = XlsxConverter::arrayToXlsx($data);
    $decoded = XlsxConverter::xlsxToArray($xlsx);

    expect($decoded)->toHaveCount(2);
    expect($decoded[0]['id'])->toBe('1');
    expect($decoded[0]['name'])->toBe('Alice');
    expect($decoded[1]['id'])->toBe('2');
    expect($decoded[1]['name'])->toBe('Bob');
});

test('handles simple list array', function () {
    $data = ['apple', 'banana', 'cherry'];

    $xlsx = XlsxConverter::arrayToXlsx($data);
    expect($xlsx)->toBeString();
    
    $decoded = XlsxConverter::xlsxToArray($xlsx);
    expect($decoded)->toBeArray();
});

test('handles mixed structure array', function () {
    $data = [
        'key1' => 'value1',
        'key2' => 'value2',
    ];

    $xlsx = XlsxConverter::arrayToXlsx($data);
    expect($xlsx)->toBeString();
    
    $decoded = XlsxConverter::xlsxToArray($xlsx);
    expect($decoded)->toBeArray();
});

test('throws exception for invalid base64 xlsx', function () {
    expect(fn () => XlsxConverter::xlsxToArray('invalid-base64'))->toThrow(InvalidArgumentException::class);
});

test('throws exception for non-existent file', function () {
    expect(fn () => XlsxConverter::xlsxToArray('/path/to/nonexistent.xlsx'))->toThrow(InvalidArgumentException::class);
});

