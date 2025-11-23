<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Database\Adapters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use LaravelPlus\Toon\Contracts\DatabaseConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Adapter for converting Query Builder results to TOON format.
 */
final class QueryBuilderAdapter implements DatabaseConverterInterface
{
    public function __construct(
        private readonly Builder|QueryBuilder $query,
        private readonly ?array $columns = null
    ) {
    }

    /**
     * Convert to TOON format.
     */
    #[\Override]
    public function toToon(): string
    {
        if ($this->columns !== null) {
            $results = $this->query->select($this->columns)->get();
        } else {
            $results = $this->query->get();
        }

        // Convert to array and ensure all objects are converted
        $array = $this->convertToArray($results->toArray());

        return Toon::encode($array);
    }

    /**
     * Convert array values to arrays recursively, handling objects.
     *
     * @param  array<mixed>  $data
     * @return array<mixed>
     */
    private function convertToArray(array $data): array
    {
        return array_map(function ($value) {
            if (is_object($value)) {
                // Handle DateTime objects
                if ($value instanceof \DateTimeInterface) {
                    return $value->format('Y-m-d\TH:i:s.u\Z');
                }
                // Handle objects with toArray method
                if (method_exists($value, 'toArray')) {
                    return $this->convertToArray($value->toArray());
                }
                // Handle objects with jsonSerialize
                if ($value instanceof \JsonSerializable) {
                    $serialized = $value->jsonSerialize();
                    return is_array($serialized) ? $this->convertToArray($serialized) : $serialized;
                }
                // Fallback to casting
                return $this->convertToArray((array) $value);
            }
            if (is_array($value)) {
                return $this->convertToArray($value);
            }
            return $value;
        }, $data);
    }
}

