<?php

namespace Modules\Controllers\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Concept: the Controllers module's provider: routes, views and migrations only.
 */
class ControllersServiceProvider extends ServiceProvider
{
    public const SLUG = 'controllers';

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
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
