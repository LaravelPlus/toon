<?php

declare(strict_types=1);

use LaravelPlus\Toon\Encoding\EncodingStrategyFactory;
use LaravelPlus\Toon\Encoding\Strategies\InlineArrayEncodingStrategy;
use LaravelPlus\Toon\Encoding\Strategies\ObjectEncodingStrategy;
use LaravelPlus\Toon\Encoding\Strategies\ScalarEncodingStrategy;
use LaravelPlus\Toon\Encoding\Strategies\TabularArrayEncodingStrategy;

test('creates scalar strategy for non-array value', function () {
    $factory = new EncodingStrategyFactory();
    $strategy = $factory->create('string');

    expect($strategy)->toBeInstanceOf(ScalarEncodingStrategy::class);
});

test('creates tabular array strategy for uniform object array', function () {
    $factory = new EncodingStrategyFactory();
    $array = [
        ['id' => 1, 'name' => 'Alice'],
        ['id' => 2, 'name' => 'Bob'],
    ];

    $strategy = $factory->createForArray($array);

    expect($strategy)->toBeInstanceOf(TabularArrayEncodingStrategy::class);
});

test('creates inline array strategy for primitive array', function () {
    $factory = new EncodingStrategyFactory();
    $array = ['apple', 'banana', 'cherry'];

    $strategy = $factory->createForArray($array);

    expect($strategy)->toBeInstanceOf(InlineArrayEncodingStrategy::class);
});

test('creates object strategy for associative array', function () {
    $factory = new EncodingStrategyFactory();
    $array = [
        'key1' => 'value1',
        'key2' => 'value2',
    ];

    $strategy = $factory->createForArray($array);

    expect($strategy)->toBeInstanceOf(ObjectEncodingStrategy::class);
});

test('creates inline array strategy for empty array', function () {
    $factory = new EncodingStrategyFactory();
    $array = [];

    $strategy = $factory->createForArray($array);

    expect($strategy)->toBeInstanceOf(InlineArrayEncodingStrategy::class);
});

test('creates object strategy for mixed array', function () {
    $factory = new EncodingStrategyFactory();
    $array = [
        'key1' => 'value1',
        'key2' => ['nested' => 'data'],
    ];

    $strategy = $factory->createForArray($array);

    expect($strategy)->toBeInstanceOf(ObjectEncodingStrategy::class);
});

