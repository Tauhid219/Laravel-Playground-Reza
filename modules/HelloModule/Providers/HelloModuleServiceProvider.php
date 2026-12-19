<?php

namespace Modules\HelloModule\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

/**
 * Concept: a module service provider.
 *
 * This class is the module's front door. App\Providers\ModuleServiceProvider
 * registers it when config('modules.modules.hello-module.enabled') is true; when the
 * flag is false this class never runs, so none of the routes, views,
 * migrations or components below exist. That is how a module "disappears".
 *
 * A Laravel package wires itself into an app with exactly these calls, so a
 * module here is structured like a small package living inside the app.
 */
class HelloModuleServiceProvider extends ServiceProvider
{
    /**
     * Used as URL prefix (/demo/hello-module), route name prefix (demo.hello-module.)
     * and the namespace for views, translations, config and Livewire components.
     */
    public const SLUG = 'hello-module';

    /**
     * Register services.
     */
    public function register(): void
    {
        // 📘 CONCEPT: mergeConfigFrom — makes Config/hello-module.php readable as config('hello-module.key').
        // It merges instead of replacing, so an app-level config/hello-module.php can override single
        // keys. It belongs in register() so other providers can read the values in their boot().
        $this->mergeConfigFrom(__DIR__.'/../Config/hello-module.php', self::SLUG);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerRoutes();

        // 📘 CONCEPT: loadViewsFrom — registers a view namespace, so view('hello-module::index')
        // resolves to Resources/views/index.blade.php. Without a namespace, two modules that
        // both have an "index" view would collide.
        $this->loadViewsFrom(__DIR__.'/../Resources/views', self::SLUG);

        // 📘 CONCEPT: loadMigrationsFrom — adds this folder to the paths `php artisan migrate`
        // scans. Note: a disabled module's migrations are not run, but tables that already
        // exist are not dropped.
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        // 📘 CONCEPT: loadTranslationsFrom — __('hello-module::file.key') reads
        // Resources/lang/{locale}/file.php.
        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', self::SLUG);

        // 📘 CONCEPT: Livewire namespace (Livewire 4) — <livewire:hello-module::counter /> resolves to
        // Modules\HelloModule\Livewire\Counter. classPath and classViewPath tell
        // `php artisan make:livewire hello-module::name --class` where to write new components.
        // Gotcha: the generated render() gets a broken view name (Livewire can only build it
        // for views under resources/views). Change it to view('hello-module::livewire.name').
        Livewire::addNamespace(
            self::SLUG,
            classNamespace: 'Modules\\HelloModule\\Livewire',
            classPath: __DIR__.'/../Livewire',
            classViewPath: __DIR__.'/../Resources/views/livewire',
        );
    }

    /**
     * Load Routes/web.php inside the module's route group.
     */
    protected function registerRoutes(): void
    {
        // 📘 CONCEPT: loadRoutesFrom — like require, but skipped when routes are cached
        // (php artisan route:cache). Wrapping it in a group gives every route in the file
        // the same prefix, name prefix and middleware, so the routes file stays short.
        Route::middleware(['web', 'auth', 'verified'])
            ->prefix('demo/'.self::SLUG)
            ->name('demo.'.self::SLUG.'.')
            ->group(fn () => $this->loadRoutesFrom(__DIR__.'/../Routes/web.php'));
    }
}
