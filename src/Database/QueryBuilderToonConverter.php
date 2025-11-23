<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Database;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use LaravelPlus\Toon\Database\Adapters\QueryBuilderAdapter;
use LaravelPlus\Toon\Toon;

/**
 * Convert Query Builder results to TOON format.
 */
final class QueryBuilderToonConverter
{
    /**
     * Convert Query Builder results to TOON format.
     *
     * @param  Builder|QueryBuilder  $query
     */
    public static function toToon(Builder|QueryBuilder $query): string
    {
        $adapter = new QueryBuilderAdapter($query);

        return $adapter->toToon();
    }

    /**
     * Convert Query Builder results to TOON format with specific columns.
     *
     * @param  Builder|QueryBuilder  $query
     * @param  array<string>  $columns
     */
    public static function toToonWithColumns(Builder|QueryBuilder $query, array $columns): string
    {
        $adapter = new QueryBuilderAdapter($query, $columns);

        return $adapter->toToon();
    }

    /**
     * Convert Query Builder chunk results to TOON format.
     *
     * @param  Builder|QueryBuilder  $query
     * @param  int  $chunkSize
     * @return \Generator<string>
     */
    public static function toToonChunked(Builder|QueryBuilder $query, int $chunkSize = 1000): \Generator
    {
        foreach ($query->lazy($chunkSize) as $chunk) {
            $data = $chunk->toArray();
            yield Toon::encode($data);
        }
    }

    /**
     * Convert Query Builder results to array.
     *
     * @param  Builder|QueryBuilder  $query
     * @param  array<string>|null  $columns
     * @return array<mixed>
     */
    public static function toArray(Builder|QueryBuilder $query, ?array $columns = null): array
    {
        if ($columns !== null) {
            $results = $query->select($columns)->get();
        } else {
            $results = $query->get();
        }

        // Convert collection to array and ensure all objects are converted to arrays
        $array = $results->toArray();
        
        // Recursively convert stdClass objects to arrays
        return array_map(function ($item) {
            if (is_object($item) && ! ($item instanceof \DateTimeInterface)) {
                return json_decode(json_encode($item), true);
            }
            if (is_array($item)) {
                return array_map(function ($subItem) {
                    if (is_object($subItem) && ! ($subItem instanceof \DateTimeInterface)) {
                        return json_decode(json_encode($subItem), true);
                    }
                    return $subItem;
                }, $item);
            }
            return $item;
        }, $array);
    }
}

