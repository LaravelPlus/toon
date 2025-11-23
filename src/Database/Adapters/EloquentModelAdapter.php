<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Database\Adapters;

use Illuminate\Database\Eloquent\Model;
use LaravelPlus\Toon\Contracts\DatabaseConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Adapter for converting Eloquent models to TOON format.
 */
final class EloquentModelAdapter implements DatabaseConverterInterface
{
    public function __construct(
        private readonly Model $model,
        private readonly ?array $relations = null
    ) {
    }

    /**
     * Convert to TOON format.
     */
    #[\Override]
    public function toToon(): string
    {
        $data = $this->model->toArray();

        if ($this->relations !== null) {
            $this->model->loadMissing($this->relations);
            foreach ($this->relations as $relation) {
                if ($this->model->relationLoaded($relation)) {
                    $related = $this->model->getRelation($relation);
                    if ($related instanceof Model) {
                        $data[$relation] = $related->toArray();
                    } elseif ($related instanceof \Illuminate\Database\Eloquent\Collection) {
                        $data[$relation] = $related->toArray();
                    }
                }
            }
        }

        return Toon::encode($data);
    }
}

