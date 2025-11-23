<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use LaravelPlus\Toon\Database\Adapters\QueryBuilderAdapter;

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
    $adapter = new QueryBuilderAdapter($query);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts query builder with columns to toon', function () {
    DB::table('users')->insert([
        ['name' => 'Alice', 'email' => 'alice@example.com', 'created_at' => now(), 'updated_at' => now()],
    ]);

    $query = DB::table('users');
    $adapter = new QueryBuilderAdapter($query, ['id', 'name']);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('name');
    expect($toon)->not->toContain('email');
});

test('handles query builder with where clause', function () {
    DB::table('users')->insert([
        ['name' => 'Alice', 'email' => 'alice@example.com', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Bob', 'email' => 'bob@example.com', 'created_at' => now(), 'updated_at' => now()],
    ]);

    $query = DB::table('users')->where('name', 'Alice');
    $adapter = new QueryBuilderAdapter($query);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('Alice');
    expect($toon)->not->toContain('Bob');
});

test('handles empty query result', function () {
    $query = DB::table('users');
    $adapter = new QueryBuilderAdapter($query);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
});

