<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Database\Adapters;

use Illuminate\Support\Collection;
use LaravelPlus\Toon\Contracts\DatabaseConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Adapter for converting Laravel Collections to TOON format.
 */
final class CollectionAdapter implements DatabaseConverterInterface
{
    public function __construct(
        private readonly Collection $collection,
        private readonly bool $preserveKeys = false,
        private readonly ?\Closure $mapper = null
    ) {
    }

    /**
     * Convert to TOON format.
     */
    #[\Override]
    public function toToon(): string
    {
        if ($this->mapper !== null) {
            $data = $this->collection->map($this->mapper)->toArray();
        } elseif ($this->preserveKeys) {
            $data = $this->collection->all();
        } else {
            $data = $this->collection->toArray();
        }

        return Toon::encode($data);
    }
}

