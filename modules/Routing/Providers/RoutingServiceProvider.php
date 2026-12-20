<?php

namespace Modules\Routing\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Routing\Models\Article;

/**
 * Concept: the Routing module's provider.
 *
 * Besides the usual module wiring (routes, views, migrations), it shows where
 * an explicit route model binding is registered: Route::bind() in boot().
 * In a normal app that line goes in AppServiceProvider::boot().
 */
class RoutingServiceProvider extends ServiceProvider
{
    public const SLUG = 'routing';

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerRouteBindings();

        Route::middleware(['web', 'auth', 'verified'])
            ->prefix('demo/'.self::SLUG)
            ->name('demo.'.self::SLUG.'.')
            ->group(fn () => $this->loadRoutesFrom(__DIR__.'/../Routes/web.php'));

        $this->loadViewsFrom(__DIR__.'/../Resources/views', self::SLUG);
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }

    /**
     * Register explicit route model bindings.
     */
    protected function registerRouteBindings(): void
    {
        // 📘 CONCEPT: Explicit binding — Route::bind() decides how a {publishedArticle} URL
        // segment becomes a model. Use it when implicit binding (find by id / column) isn't
        // enough, e.g. extra conditions like "must be published". Throwing
        // ModelNotFoundException (firstOrFail) turns into a 404.
        // Gotcha: bindings are global per parameter NAME, so use a name no other module uses.
        Route::bind('publishedArticle', fn (string $value): Article => Article::query()
            ->published()
            ->where('slug', $value)
            ->firstOrFail());
    }
}
