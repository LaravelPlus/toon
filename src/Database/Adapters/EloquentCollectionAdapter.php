<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Database\Adapters;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use LaravelPlus\Toon\Contracts\DatabaseConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Adapter for converting Eloquent collections to TOON format.
 */
final class EloquentCollectionAdapter implements DatabaseConverterInterface
{
    public function __construct(
        private readonly EloquentCollection $collection,
        private readonly ?array $relations = null
    ) {
    }

    /**
     * Convert to TOON format.
     */
    #[\Override]
    public function toToon(): string
    {
        if ($this->relations !== null && ! $this->collection->isEmpty()) {
            $this->collection->loadMissing($this->relations);
        }

        $data = $this->collection->toArray();

        return Toon::encode($data);
    }
}

