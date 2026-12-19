<?php

namespace App\Providers;

use App\Support\ModuleRegistry;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

/**
 * Concept: the central "module loader".
 *
 * This is the only module-related provider listed in bootstrap/providers.php.
 * It reads config/modules.php and registers the service provider of every
 * enabled module. Each module provider then loads its own routes, views,
 * migrations, translations and config.
 *
 * Why a provider that registers providers? Laravel only knows about providers
 * listed in bootstrap/providers.php or discovered from composer packages.
 * Packages like nwidart/laravel-modules do exactly this under the hood; here we
 * do it by hand so the mechanism is visible.
 */
class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Provider classes from config/modules.php that could not be found.
     *
     * @var array<string, string> slug => provider class
     */
    private array $missingProviders = [];

    /**
     * Register services.
     */
    public function register(): void
    {
        // 📘 CONCEPT: Singleton binding — one registry per request. Config is already
        // loaded at this point (LoadConfiguration runs before RegisterProviders), so
        // reading config() inside register() is safe.
        $this->app->singleton(
            ModuleRegistry::class,
            fn (): ModuleRegistry => new ModuleRegistry(config('modules.modules', [])),
        );

        foreach ($this->app->make(ModuleRegistry::class)->enabled() as $slug => $module) {
            $provider = $module['provider'] ?? null;

            // 📘 CONCEPT: Fault isolation — a typo or a deleted module folder must not take
            // the whole app down. Skip it here and report it once the app has booted.
            if (! is_string($provider) || ! class_exists($provider)) {
                $this->missingProviders[$slug] = (string) $provider;

                continue;
            }

            // 📘 CONCEPT: Registering a provider at runtime — $this->app->register() runs the
            // module provider's register() now and its boot() when the app boots, exactly as
            // if it were listed in bootstrap/providers.php.
            $this->app->register($provider);
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Logging is done in boot(), not register(): in register() other providers
        // may not be ready yet, so register() should only bind things.
        foreach ($this->missingProviders as $slug => $provider) {
            Log::warning("Module [{$slug}] was skipped: provider class [{$provider}] not found.");
        }
    }
}
