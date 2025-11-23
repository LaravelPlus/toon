<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Database;

use Illuminate\Support\Collection;
use LaravelPlus\Toon\Database\Adapters\CollectionAdapter;

/**
 * Convert Laravel Collections to TOON format.
 */
final class CollectionToonConverter
{
    /**
     * Convert Collection to TOON format.
     */
    public static function toToon(Collection $collection): string
    {
        $adapter = new CollectionAdapter($collection);

        return $adapter->toToon();
    }

    /**
     * Convert Collection to TOON format with key preservation.
     */
    public static function toToonWithKeys(Collection $collection): string
    {
        $adapter = new CollectionAdapter($collection, preserveKeys: true);

        return $adapter->toToon();
    }

    /**
     * Convert Collection to TOON format with mapping.
     *
     * @param  callable  $callback
     */
    public static function toToonMapped(Collection $collection, callable $callback): string
    {
        $adapter = new CollectionAdapter($collection, mapper: $callback);

        return $adapter->toToon();
    }

    /**
     * Convert Collection to array.
     */
    public static function toArray(Collection $collection): array
    {
        return $collection->toArray();
    }
}

