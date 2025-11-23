<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Cache;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\Facades\Cache;

/**
 * Cache manager for TOON operations.
 */
final class ToonCacheManager
{
    private CacheRepository $cache;

    private string $prefix;

    private ?int $defaultTtl;

    public function __construct(
        ?CacheRepository $cache = null,
        string $prefix = 'toon:',
        ?int $defaultTtl = null
    ) {
        $this->cache = $cache ?? Cache::store();
        $this->prefix = $prefix;
        $this->defaultTtl = $defaultTtl;
    }

    /**
     * Get cached value or execute callback and cache result.
     *
     * @param  string  $key
     * @param  callable  $callback
     * @param  int|null  $ttl
     * @return mixed
     */
    public function remember(string $key, callable $callback, ?int $ttl = null): mixed
    {
        $fullKey = $this->getKey($key);
        $ttl = $ttl ?? $this->defaultTtl;

        if ($ttl !== null) {
            return $this->cache->remember($fullKey, $ttl, $callback);
        }

        return $this->cache->rememberForever($fullKey, $callback);
    }

    /**
     * Get cached value.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->cache->get($this->getKey($key), $default);
    }

    /**
     * Store value in cache.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @param  int|null  $ttl
     * @return bool
     */
    public function put(string $key, mixed $value, ?int $ttl = null): bool
    {
        $fullKey = $this->getKey($key);
        $ttl = $ttl ?? $this->defaultTtl;

        if ($ttl !== null) {
            return $this->cache->put($fullKey, $value, $ttl);
        }

        return $this->cache->forever($fullKey, $value);
    }

    /**
     * Check if key exists in cache.
     *
     * @param  string  $key
     * @return bool
     */
    public function has(string $key): bool
    {
        return $this->cache->has($this->getKey($key));
    }

    /**
     * Remove key from cache.
     *
     * @param  string  $key
     * @return bool
     */
    public function forget(string $key): bool
    {
        return $this->cache->forget($this->getKey($key));
    }

    /**
     * Clear all TOON cache entries.
     *
     * @return bool
     */
    public function flush(): bool
    {
        // Note: This will clear the entire cache store, not just TOON entries
        // For more granular control, consider using tags if supported
        if (method_exists($this->cache, 'tags')) {
            return $this->cache->tags(['toon'])->flush();
        }

        return $this->cache->flush();
    }

    /**
     * Generate cache key for data.
     *
     * @param  mixed  $data
     * @return string
     */
    public function generateKey(mixed $data): string
    {
        if (is_string($data)) {
            return 'str:'.md5($data);
        }

        if (is_array($data)) {
            return 'arr:'.md5(serialize($data));
        }

        return 'obj:'.md5(serialize($data));
    }

    /**
     * Generate cache key for model.
     *
     * @param  string  $modelClass
     * @param  int|string  $id
     * @param  array<string>|null  $relations
     * @return string
     */
    public function generateModelKey(string $modelClass, int|string $id, ?array $relations = null): string
    {
        $key = "model:{$modelClass}:{$id}";
        if ($relations !== null) {
            $sorted = $relations;
            sort($sorted);
            $key .= ':'.implode(',', $sorted);
        }

        return $key;
    }

    /**
     * Generate cache key for query builder.
     *
     * @param  string  $table
     * @param  array<string>|null  $columns
     * @param  string|null  $queryHash
     * @return string
     */
    public function generateQueryKey(string $table, ?array $columns = null, ?string $queryHash = null): string
    {
        $key = "query:{$table}";
        if ($columns !== null) {
            $key .= ':'.implode(',', $columns);
        }
        if ($queryHash !== null) {
            $key .= ":{$queryHash}";
        }

        return $key;
    }

    /**
     * Get full cache key with prefix.
     *
     * @param  string  $key
     * @return string
     */
    private function getKey(string $key): string
    {
        return $this->prefix.$key;
    }

    /**
     * Get the cache repository instance.
     *
     * @return CacheRepository
     */
    public function getCache(): CacheRepository
    {
        return $this->cache;
    }
}

