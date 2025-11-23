<?php

declare(strict_types=1);

use LaravelPlus\Toon\Database\CollectionToonConverter;

test('converts collection to toon', function () {
    $collection = collect([
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ]);

    $toon = CollectionToonConverter::toToon($collection);
    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts collection with preserve keys to toon', function () {
    $collection = collect([
        'a' => ['id' => 1, 'name' => 'Alice'],
        'b' => ['id' => 2, 'name' => 'Bob'],
    ]);

    $toon = CollectionToonConverter::toToonWithKeys($collection);
    expect($toon)->toBeString();
});

test('converts collection with mapper to toon', function () {
    $collection = collect([
        ['id' => 1, 'name' => 'Alice', 'email' => 'alice@example.com'],
        ['id' => 2, 'name' => 'Bob', 'email' => 'bob@example.com'],
    ]);

    $toon = CollectionToonConverter::toToonMapped($collection, fn ($item) => [
        'id' => $item['id'],
        'name' => $item['name'],
    ]);

    expect($toon)->toBeString();
    expect($toon)->toContain('name');
    expect($toon)->not->toContain('email');
});

test('converts collection to array', function () {
    $collection = collect([
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ]);

    $array = CollectionToonConverter::toArray($collection);
    expect($array)->toBeArray();
    expect($array)->toHaveCount(2);
});

test('handles empty collection', function () {
    $collection = collect([]);

    $toon = CollectionToonConverter::toToon($collection);
    expect($toon)->toBeString();
});

test('handles collection with mixed types', function () {
    $collection = collect([
        'string' => 'value',
        'number' => 42,
        'array' => ['nested' => 'data'],
    ]);

    $toon = CollectionToonConverter::toToon($collection);
    expect($toon)->toBeString();
});

