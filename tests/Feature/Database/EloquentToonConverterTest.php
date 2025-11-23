<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use LaravelPlus\Toon\Database\EloquentToonConverter;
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

test('converts eloquent model to toon', function () {
    $user = User::create([
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ]);

    $toon = EloquentToonConverter::toToon($user);
    expect($toon)->toBeString();
    expect($toon)->toContain('name');
    expect($toon)->toContain('Alice');
});

test('converts eloquent model with relations to toon', function () {
    $user = User::create([
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ]);

    Post::create([
        'user_id' => $user->id,
        'title' => 'First Post',
        'content' => 'Content here',
    ]);

    $toon = EloquentToonConverter::withRelationsToToon($user, ['posts']);
    expect($toon)->toBeString();
    expect($toon)->toContain('posts');
});

test('converts eloquent collection to toon', function () {
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    User::create(['name' => 'Bob', 'email' => 'bob@example.com']);

    $users = User::all();
    $toon = EloquentToonConverter::collectionToToon($users);

    expect($toon)->toBeString();
    expect($toon)->toContain('data');
});

test('converts eloquent collection with relations to toon', function () {
    $user1 = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $user2 = User::create(['name' => 'Bob', 'email' => 'bob@example.com']);

    Post::create(['user_id' => $user1->id, 'title' => 'Post 1', 'content' => 'Content']);
    Post::create(['user_id' => $user2->id, 'title' => 'Post 2', 'content' => 'Content']);

    $users = User::all();
    $toon = EloquentToonConverter::collectionWithRelationsToToon($users, ['posts']);

    expect($toon)->toBeString();
    expect($toon)->toContain('posts');
});

test('converts model to array', function () {
    $user = User::create([
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ]);

    $array = EloquentToonConverter::toArray($user);
    expect($array)->toBeArray();
    expect($array['name'])->toBe('Alice');
});

test('converts collection to array', function () {
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    User::create(['name' => 'Bob', 'email' => 'bob@example.com']);

    $users = User::all();
    $array = EloquentToonConverter::collectionToArray($users);

    expect($array)->toBeArray();
    expect($array)->toHaveCount(2);
});

