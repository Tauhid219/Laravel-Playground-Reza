<?php

namespace Modules\Blade\Providers;

use App\Support\ModuleRegistry;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Concept: registering Blade components and directives from a module.
 *
 * In a normal app none of the component registration is needed:
 * resources/views/components/alert.blade.php is <x-alert> and
 * App\View\Components\StatCard is <x-stat-card> automatically. A module's
 * folders aren't Laravel's defaults, so we tell Blade where to look.
 */
class BladeServiceProvider extends ServiceProvider
{
    public const SLUG = 'blade';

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

        $this->registerComponents();
        $this->registerDirectives();
    }

    /**
     * Make the module's components available as <x-blade::name>.
     */
    protected function registerComponents(): void
    {
        // 📘 CONCEPT: Anonymous components — a Blade file is the whole component, no class.
        // <x-blade::alert> renders Resources/views/components/alert.blade.php.
        Blade::anonymousComponentPath(__DIR__.'/../Resources/views/components', self::SLUG);

        // 📘 CONCEPT: Class components — <x-blade::stat-card> is Modules\Blade\View\Components\StatCard.
        // Use a class when the component needs logic or dependencies, not just markup.
        Blade::componentNamespace('Modules\\Blade\\View\\Components', self::SLUG);
    }

    /**
     * Custom directives. Gotcha: directives are global (no namespace), so they are
     * available in every view and a name used by two modules would clash.
     */
    protected function registerDirectives(): void
    {
        // 📘 CONCEPT: Blade::directive — receives the expression as a STRING and returns PHP
        // code that is compiled into the cached view. It runs once at compile time, not per
        // render, so after changing it run `php artisan view:clear`.
        Blade::directive('bdt', fn (string $expression): string => "<?php echo '৳ '.number_format({$expression}, 2); ?>");

        // 📘 CONCEPT: Blade::if — a custom conditional: @moduleEnabled('slug') ... @else ... @endmoduleEnabled.
        // Unlike directive(), the closure runs at render time with real values.
        Blade::if('moduleEnabled', fn (string $slug): bool => app(ModuleRegistry::class)->isEnabled($slug));
    }
}
