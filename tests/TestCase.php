<?php

namespace Tests;

use App\Support\ModuleRegistry;
use Closure;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\RegisterProviders;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Fortify\Features;

abstract class TestCase extends BaseTestCase
{
    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }

    /**
     * Skip the current test when a module is switched off in config/modules.php,
     * so disabling a module never turns the test suite red.
     */
    protected function skipIfModuleDisabled(string $slug): void
    {
        if (! $this->app->make(ModuleRegistry::class)->isEnabled($slug)) {
            $this->markTestSkipped("Module [{$slug}] is disabled in config/modules.php.");
        }
    }

    /**
     * Boot a brand-new application in which the given modules are switched off.
     *
     * Module providers are registered while the app boots, so changing
     * config('modules...') inside a running test is too late. Instead we build a
     * fresh app and flip the flags just before providers are registered.
     *
     * The new app has an empty in-memory database: act as an unsaved user
     * (User::factory()->make()) rather than querying the database.
     */
    public function rebootWithModulesDisabled(string ...$slugs): void
    {
        $this->rebootApplication(function (Application $app) use ($slugs): void {
            foreach ($slugs as $slug) {
                $app['config']->set("modules.modules.{$slug}.enabled", false);
            }
        });
    }

    /**
     * Boot a brand-new application, running $beforeProviders after config is
     * loaded but before any service provider is registered.
     *
     * @param  Closure(Application): void  $beforeProviders
     */
    public function rebootApplication(Closure $beforeProviders): void
    {
        /** @var Application $app */
        $app = require Application::inferBasePath().'/bootstrap/app.php';

        $app->beforeBootstrapping(RegisterProviders::class, $beforeProviders);
        $app->make(Kernel::class)->bootstrap();

        $this->app = $app;
    }
}
