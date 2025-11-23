<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use LaravelPlus\Toon\Database\Adapters\CollectionAdapter;
use LaravelPlus\Toon\Database\Adapters\EloquentCollectionAdapter;
use LaravelPlus\Toon\Database\Adapters\EloquentModelAdapter;
use LaravelPlus\Toon\Database\Adapters\QueryBuilderAdapter;
use LaravelPlus\Toon\Factories\ConverterFactory;
use LaravelPlus\Toon\Tests\Models\User;

beforeEach(function () {
    Schema::create('users', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->timestamps();
    });
});

test('creates eloquent model adapter', function () {
    $factory = new ConverterFactory();
    $user = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);

    $adapter = $factory->create($user);

    expect($adapter)->toBeInstanceOf(EloquentModelAdapter::class);
});

test('creates eloquent model adapter with relations', function () {
    $factory = new ConverterFactory();
    $user = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);

    $adapter = $factory->create($user, ['posts']);

    expect($adapter)->toBeInstanceOf(EloquentModelAdapter::class);
});

test('creates eloquent collection adapter', function () {
    $factory = new ConverterFactory();
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $users = User::all();

    $adapter = $factory->create($users);

    expect($adapter)->toBeInstanceOf(EloquentCollectionAdapter::class);
});

test('creates eloquent collection adapter with relations', function () {
    $factory = new ConverterFactory();
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $users = User::all();

    $adapter = $factory->create($users, ['posts']);

    expect($adapter)->toBeInstanceOf(EloquentCollectionAdapter::class);
});

test('creates query builder adapter', function () {
    $factory = new ConverterFactory();
    $query = User::query();

    $adapter = $factory->create($query);

    expect($adapter)->toBeInstanceOf(QueryBuilderAdapter::class);
});

test('creates query builder adapter with columns', function () {
    $factory = new ConverterFactory();
    $query = User::query();

    $adapter = $factory->create($query, ['id', 'name']);

    expect($adapter)->toBeInstanceOf(QueryBuilderAdapter::class);
});

test('creates collection adapter', function () {
    $factory = new ConverterFactory();
    $collection = collect([['id' => 1, 'name' => 'Alice']]);

    $adapter = $factory->create($collection);

    expect($adapter)->toBeInstanceOf(CollectionAdapter::class);
});

test('creates collection adapter with preserve keys', function () {
    $factory = new ConverterFactory();
    $collection = collect(['a' => ['id' => 1]]);

    $adapter = $factory->create($collection, true);

    expect($adapter)->toBeInstanceOf(CollectionAdapter::class);
});

test('creates collection adapter with mapper', function () {
    $factory = new ConverterFactory();
    $collection = collect([['id' => 1, 'name' => 'Alice']]);

    $adapter = $factory->create($collection, false, fn ($item) => ['id' => $item['id']]);

    expect($adapter)->toBeInstanceOf(CollectionAdapter::class);
});

test('throws exception for unsupported type', function () {
    $factory = new ConverterFactory();

    expect(fn () => $factory->create('string'))
        ->toThrow(InvalidArgumentException::class);
});

test('creates adapter for model using specific method', function () {
    $factory = new ConverterFactory();
    $user = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);

    $adapter = $factory->createForModel($user, ['posts']);

    expect($adapter)->toBeInstanceOf(EloquentModelAdapter::class);
});

test('creates adapter for eloquent collection using specific method', function () {
    $factory = new ConverterFactory();
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $users = User::all();

    $adapter = $factory->createForEloquentCollection($users, ['posts']);

    expect($adapter)->toBeInstanceOf(EloquentCollectionAdapter::class);
});

test('creates adapter for query builder using specific method', function () {
    $factory = new ConverterFactory();
    $query = User::query();

    $adapter = $factory->createForQueryBuilder($query, ['id', 'name']);

    expect($adapter)->toBeInstanceOf(QueryBuilderAdapter::class);
});

test('creates adapter for collection using specific method', function () {
    $factory = new ConverterFactory();
    $collection = collect([['id' => 1]]);

    $adapter = $factory->createForCollection($collection, true, fn ($item) => $item);

    expect($adapter)->toBeInstanceOf(CollectionAdapter::class);
});

