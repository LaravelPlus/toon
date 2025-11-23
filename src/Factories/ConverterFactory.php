<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Factories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use LaravelPlus\Toon\Contracts\DatabaseConverterInterface;
use LaravelPlus\Toon\Database\Adapters\CollectionAdapter;
use LaravelPlus\Toon\Database\Adapters\EloquentCollectionAdapter;
use LaravelPlus\Toon\Database\Adapters\EloquentModelAdapter;
use LaravelPlus\Toon\Database\Adapters\QueryBuilderAdapter;

/**
 * Factory for creating appropriate database converters based on input type.
 */
final class ConverterFactory
{
    /**
     * Create appropriate converter for the given input.
     *
     * @param  mixed  $input
     * @param  mixed  ...$options
     * @return DatabaseConverterInterface
     */
    public function create(mixed $input, mixed ...$options): DatabaseConverterInterface
    {
        if ($input instanceof Model) {
            $relations = $options[0] ?? null;

            return new EloquentModelAdapter($input, $relations);
        }

        if ($input instanceof EloquentCollection) {
            $relations = $options[0] ?? null;

            return new EloquentCollectionAdapter($input, $relations);
        }

        if ($input instanceof Builder || $input instanceof QueryBuilder) {
            $columns = $options[0] ?? null;

            return new QueryBuilderAdapter($input, $columns);
        }

        if ($input instanceof Collection) {
            $preserveKeys = $options[0] ?? false;
            $mapper = $options[1] ?? null;

            return new CollectionAdapter($input, $preserveKeys, $mapper);
        }

        $type = is_object($input) ? get_class($input) : gettype($input);
        throw new \InvalidArgumentException('Unsupported input type: '.$type);
    }

    /**
     * Create converter for Eloquent model.
     */
    public function createForModel(Model $model, ?array $relations = null): DatabaseConverterInterface
    {
        return new EloquentModelAdapter($model, $relations);
    }

    /**
     * Create converter for Eloquent collection.
     */
    public function createForEloquentCollection(EloquentCollection $collection, ?array $relations = null): DatabaseConverterInterface
    {
        return new EloquentCollectionAdapter($collection, $relations);
    }

    /**
     * Create converter for Query Builder.
     */
    public function createForQueryBuilder(Builder|QueryBuilder $query, ?array $columns = null): DatabaseConverterInterface
    {
        return new QueryBuilderAdapter($query, $columns);
    }

    /**
     * Create converter for Laravel Collection.
     */
    public function createForCollection(Collection $collection, bool $preserveKeys = false, ?\Closure $mapper = null): DatabaseConverterInterface
    {
        return new CollectionAdapter($collection, $preserveKeys, $mapper);
    }
}

