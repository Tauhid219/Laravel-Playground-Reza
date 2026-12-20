<?php

namespace Modules\LivewireBasics\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

/**
 * Concept: wiring a module that ships Livewire components.
 */
class LivewireBasicsServiceProvider extends ServiceProvider
{
    public const SLUG = 'livewire-basics';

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

        // 📘 CONCEPT: Livewire namespace — <livewire:livewire-basics::counter /> resolves to
        // Modules\LivewireBasics\Livewire\Counter. In a normal app, components in app/Livewire
        // are found without any registration.
        Livewire::addNamespace(
            self::SLUG,
            classNamespace: 'Modules\\LivewireBasics\\Livewire',
            classPath: __DIR__.'/../Livewire',
            classViewPath: __DIR__.'/../Resources/views/livewire',
        );
    }
}
