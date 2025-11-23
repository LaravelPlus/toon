<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use LaravelPlus\Toon\Database\Adapters\CollectionAdapter;

test('converts collection to toon', function () {
    $collection = collect([
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ]);

    $adapter = new CollectionAdapter($collection);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts collection with preserve keys to toon', function () {
    $collection = collect([
        'a' => ['id' => 1, 'name' => 'Alice'],
        'b' => ['id' => 2, 'name' => 'Bob'],
    ]);

    $adapter = new CollectionAdapter($collection, preserveKeys: true);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
});

test('converts collection with mapper to toon', function () {
    $collection = collect([
        ['id' => 1, 'name' => 'Alice', 'email' => 'alice@example.com'],
        ['id' => 2, 'name' => 'Bob', 'email' => 'bob@example.com'],
    ]);

    $adapter = new CollectionAdapter($collection, mapper: fn ($item) => [
        'id' => $item['id'],
        'name' => $item['name'],
    ]);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('name');
    expect($toon)->not->toContain('email');
});

test('handles empty collection', function () {
    $collection = collect([]);

    $adapter = new CollectionAdapter($collection);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
});

test('handles collection with mixed types', function () {
    $collection = collect([
        'string' => 'value',
        'number' => 42,
        'array' => ['nested' => 'data'],
    ]);

    $adapter = new CollectionAdapter($collection);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
});

test('handles collection without preserve keys', function () {
    $collection = collect([
        'a' => ['id' => 1, 'name' => 'Alice'],
        'b' => ['id' => 2, 'name' => 'Bob'],
    ]);

    $adapter = new CollectionAdapter($collection, preserveKeys: false);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
});

