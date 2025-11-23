<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use LaravelPlus\Toon\Cache\ToonCacheManager;

beforeEach(function () {
    Cache::flush();
});

test('remembers value with ttl', function () {
    $manager = new ToonCacheManager(Cache::store(), 'toon:', 60);

    $value = $manager->remember('test', fn () => 'cached-value', 30);

    expect($value)->toBe('cached-value');
    expect($manager->get('test'))->toBe('cached-value');
});

test('remembers value forever when ttl is null', function () {
    $manager = new ToonCacheManager(Cache::store(), 'toon:', null);

    $value = $manager->remember('test', fn () => 'cached-value');

    expect($value)->toBe('cached-value');
    expect($manager->get('test'))->toBe('cached-value');
});

test('gets cached value', function () {
    $manager = new ToonCacheManager();
    Cache::put('toon:test', 'cached-value', 60);

    $value = $manager->get('test');

    expect($value)->toBe('cached-value');
});

test('gets default value when key not found', function () {
    $manager = new ToonCacheManager();

    $value = $manager->get('nonexistent', 'default');

    expect($value)->toBe('default');
});

test('puts value in cache with ttl', function () {
    $manager = new ToonCacheManager(Cache::store(), 'toon:', 60);

    $result = $manager->put('test', 'value', 30);

    expect($result)->toBeTrue();
    expect($manager->get('test'))->toBe('value');
});

test('puts value in cache forever when ttl is null', function () {
    $manager = new ToonCacheManager(Cache::store(), 'toon:', null);

    $result = $manager->put('test', 'value');

    expect($result)->toBeTrue();
    expect($manager->get('test'))->toBe('value');
});

test('checks if key exists', function () {
    $manager = new ToonCacheManager();
    Cache::put('toon:test', 'value', 60);

    expect($manager->has('test'))->toBeTrue();
    expect($manager->has('nonexistent'))->toBeFalse();
});

test('forgets key from cache', function () {
    $manager = new ToonCacheManager();
    Cache::put('toon:test', 'value', 60);

    $result = $manager->forget('test');

    expect($result)->toBeTrue();
    expect($manager->has('test'))->toBeFalse();
});

test('flushes cache', function () {
    $manager = new ToonCacheManager();
    Cache::put('toon:test1', 'value1', 60);
    Cache::put('toon:test2', 'value2', 60);

    $result = $manager->flush();

    expect($result)->toBeTrue();
});

test('generates key for string data', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateKey('test-string');

    expect($key)->toStartWith('str:');
    expect($key)->toHaveLength(36); // 'str:' (4) + 32 char md5
});

test('generates key for array data', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateKey(['key' => 'value']);

    expect($key)->toStartWith('arr:');
});

test('generates key for object data', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateKey(new stdClass());

    expect($key)->toStartWith('obj:');
});

test('generates model key', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateModelKey('App\\Models\\User', 1);

    expect($key)->toBe('model:App\\Models\\User:1');
});

test('generates model key with relations', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateModelKey('App\\Models\\User', 1, ['posts', 'comments']);

    expect($key)->toContain('model:App\\Models\\User:1');
    expect($key)->toContain('comments');
    expect($key)->toContain('posts');
});

test('generates query key', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateQueryKey('users');

    expect($key)->toBe('query:users');
});

test('generates query key with columns', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateQueryKey('users', ['id', 'name']);

    expect($key)->toBe('query:users:id,name');
});

test('generates query key with hash', function () {
    $manager = new ToonCacheManager();

    $key = $manager->generateQueryKey('users', ['id', 'name'], 'abc123');

    expect($key)->toBe('query:users:id,name:abc123');
});

test('uses custom prefix', function () {
    $manager = new ToonCacheManager(Cache::store(), 'custom:');

    $manager->put('test', 'value', 60);

    expect(Cache::has('custom:test'))->toBeTrue();
});

test('gets cache repository', function () {
    $manager = new ToonCacheManager();

    $cache = $manager->getCache();

    expect($cache)->toBeInstanceOf(\Illuminate\Contracts\Cache\Repository::class);
});

