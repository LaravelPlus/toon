<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use LaravelPlus\Toon\Database\Adapters\EloquentModelAdapter;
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

test('converts model to toon', function () {
    $user = User::create([
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ]);

    $adapter = new EloquentModelAdapter($user);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('name');
    expect($toon)->toContain('Alice');
});

test('converts model with relations to toon', function () {
    $user = User::create([
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ]);

    Post::create([
        'user_id' => $user->id,
        'title' => 'First Post',
        'content' => 'Content here',
    ]);

    $adapter = new EloquentModelAdapter($user, ['posts']);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->toContain('posts');
});

test('handles model without relations', function () {
    $user = User::create([
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ]);

    $adapter = new EloquentModelAdapter($user);
    $toon = $adapter->toToon();

    expect($toon)->toBeString();
    expect($toon)->not->toContain('posts');
});

