<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use LaravelPlus\Toon\Database\Adapters\EloquentCollectionAdapter;
use LaravelPlus\Toon\Tests\Models\Post;
use LaravelPlus\Toon\Tests\Models\User;

beforeEach(function () {
    Schema::create('users', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->timestamps();
    });

    Schema::create('posts', function ($table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('title');
        $table->text('content');
        $table->timestamps();
    });
});

test('converts collection to toon', function () {
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    User::create(['name' => 'Bob', 'email' => 'bob@example.com']);

    $users = User::all();
    $adapter = new EloquentCollectionAdapter($users);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts collection with relations to toon', function () {
    $user1 = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $user2 = User::create(['name' => 'Bob', 'email' => 'bob@example.com']);

    Post::create(['user_id' => $user1->id, 'title' => 'Post 1', 'content' => 'Content']);
    Post::create(['user_id' => $user2->id, 'title' => 'Post 2', 'content' => 'Content']);

    $users = User::all();
    $adapter = new EloquentCollectionAdapter($users, ['posts']);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('posts');
});

test('handles empty collection', function () {
    $users = User::all();
    $adapter = new EloquentCollectionAdapter($users);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
});

test('handles collection without relations', function () {
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);

    $users = User::all();
    $adapter = new EloquentCollectionAdapter($users);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->not->toContain('posts');
});

