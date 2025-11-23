<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use LaravelPlus\Toon\Database\QueryBuilderToonConverter;
use LaravelPlus\Toon\Tests\Models\User;

beforeEach(function () {
    Schema::create('users', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->timestamps();
    });
});

test('converts query builder to toon', function () {
    DB::table('users')->insert([
        ['name' => 'Alice', 'email' => 'alice@example.com', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Bob', 'email' => 'bob@example.com', 'created_at' => now(), 'updated_at' => now()],
    ]);

    $query = DB::table('users');
    $toon = QueryBuilderToonConverter::toToon($query);

    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts query builder with columns to toon', function () {
    DB::table('users')->insert([
        ['name' => 'Alice', 'email' => 'alice@example.com', 'created_at' => now(), 'updated_at' => now()],
    ]);

    $query = DB::table('users');
    $toon = QueryBuilderToonConverter::toToonWithColumns($query, ['id', 'name']);

    expect($toon)->toBeString();
    expect($toon)->toContain('name');
    expect($toon)->not->toContain('email');
});

test('converts query builder with where clause to toon', function () {
    DB::table('users')->insert([
        ['name' => 'Alice', 'email' => 'alice@example.com', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Bob', 'email' => 'bob@example.com', 'created_at' => now(), 'updated_at' => now()],
    ]);

    $query = DB::table('users')->where('name', 'Alice');
    $toon = QueryBuilderToonConverter::toToon($query);

    expect($toon)->toBeString();
    expect($toon)->toContain('Alice');
    expect($toon)->not->toContain('Bob');
});

test('converts eloquent query builder to toon', function () {
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    User::create(['name' => 'Bob', 'email' => 'bob@example.com']);

    $query = User::query();
    $toon = QueryBuilderToonConverter::toToon($query);

    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts query builder to array', function () {
    DB::table('users')->insert([
        ['name' => 'Alice', 'email' => 'alice@example.com', 'created_at' => now(), 'updated_at' => now()],
    ]);

    $query = DB::table('users');
    $array = QueryBuilderToonConverter::toArray($query);

    expect($array)->toBeArray();
    expect($array)->toHaveCount(1);
    expect($array[0]['name'])->toBe('Alice');
});

