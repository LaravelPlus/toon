<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Database;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use LaravelPlus\Toon\Database\Adapters\EloquentCollectionAdapter;
use LaravelPlus\Toon\Database\Adapters\EloquentModelAdapter;

/**
 * Convert Eloquent models and collections to TOON format.
 */
final class EloquentToonConverter
{
    /**
     * Convert Eloquent model to array.
     *
     * @return array<string, mixed>
     */
    public static function toArray(Model $model): array
    {
        return $model->toArray();
    }

    /**
     * Convert Eloquent collection to array.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function collectionToArray(EloquentCollection $collection): array
    {
        return $collection->toArray();
    }

    /**
     * Convert Eloquent model to TOON format.
     */
    public static function toToon(Model $model): string
    {
        $adapter = new EloquentModelAdapter($model);

        return $adapter->toToon();
    }

    /**
     * Convert Eloquent collection to TOON format.
     */
    public static function collectionToToon(EloquentCollection $collection): string
    {
        $adapter = new EloquentCollectionAdapter($collection);

        return $adapter->toToon();
    }

    /**
     * Convert Eloquent model with relationships to TOON format.
     *
     * @param  array<string>|null  $relations
     */
    public static function withRelationsToToon(Model $model, ?array $relations = null): string
    {
        $adapter = new EloquentModelAdapter($model, $relations);

        return $adapter->toToon();
    }

    /**
     * Convert Eloquent collection with relationships to TOON format.
     *
     * @param  array<string>|null  $relations
     */
    public static function collectionWithRelationsToToon(EloquentCollection $collection, ?array $relations = null): string
    {
        $adapter = new EloquentCollectionAdapter($collection, $relations);

        return $adapter->toToon();
    }
}

