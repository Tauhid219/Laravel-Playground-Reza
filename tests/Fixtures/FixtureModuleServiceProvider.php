<?php

namespace Tests\Fixtures;

use Illuminate\Support\ServiceProvider;

/**
 * A stand-in module provider for testing App\Providers\ModuleServiceProvider
 * without depending on any real module.
 */
class FixtureModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->instance('fixture-module.registered', true);
    }
}
