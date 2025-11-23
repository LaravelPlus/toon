<?php

declare(strict_types=1);

namespace LaravelPlus\Toon;

use Illuminate\Support\ServiceProvider;

/**
 * Service provider for TOON package.
 */
final class ToonServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(
            \LaravelPlus\Toon\Contracts\ToonManagerInterface::class,
            ToonManager::class
        );

        $this->app->alias(
            \LaravelPlus\Toon\Contracts\ToonManagerInterface::class,
            'toon'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/toon.php' => config_path('toon.php'),
        ], 'toon-config');
    }
}

