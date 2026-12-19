<?php

namespace Modules\Core\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Concept: the one module that is not a demo.
 *
 * Core owns the feature dashboard at /dashboard, the page Fortify redirects
 * to after login (config/fortify.php 'home'). It is marked 'required' in
 * config/modules.php, so App\Support\ModuleRegistry always treats it as enabled.
 *
 * Compare with stubs/module/provider.stub: Core skips the /demo/{slug} route
 * prefix and only loads what it actually has (routes and views).
 */
class CoreServiceProvider extends ServiceProvider
{
    public const SLUG = 'core';

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // 📘 CONCEPT: Route group without a prefix — /dashboard and the route name
        // 'dashboard' stay exactly what the starter kit, Fortify and its tests expect.
        Route::middleware(['web', 'auth', 'verified'])
            ->group(fn () => $this->loadRoutesFrom(__DIR__.'/../Routes/web.php'));

        // 📘 CONCEPT: loadViewsFrom — view('core::dashboard') resolves to
        // modules/Core/Resources/views/dashboard.blade.php.
        $this->loadViewsFrom(__DIR__.'/../Resources/views', self::SLUG);
    }
}
