<?php

namespace Modules\Validation\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Concept: the Validation module's provider: routes and views only.
 * Validation needs no registration; rules and Form Requests are plain classes.
 */
class ValidationServiceProvider extends ServiceProvider
{
    public const SLUG = 'validation';

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Route::middleware(['web', 'auth', 'verified'])
            ->prefix('demo/'.self::SLUG)
            ->name('demo.'.self::SLUG.'.')
            ->group(fn () => $this->loadRoutesFrom(__DIR__.'/../Routes/web.php'));

        $this->loadViewsFrom(__DIR__.'/../Resources/views', self::SLUG);
    }
}
