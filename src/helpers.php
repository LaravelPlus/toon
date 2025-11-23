<?php

declare(strict_types=1);

use LaravelPlus\Toon\Contracts\ToonManagerInterface;

if (! function_exists('toon')) {
    /**
     * Global helper function for TOON operations.
     *
     * @param  array<mixed>|string|null  $data
     * @return \LaravelPlus\Toon\ToonHelper
     */
    function toon(array|string|null $data = null): \LaravelPlus\Toon\ToonHelper
    {
        return new \LaravelPlus\Toon\ToonHelper(
            app(ToonManagerInterface::class),
            $data
        );
    }
}

