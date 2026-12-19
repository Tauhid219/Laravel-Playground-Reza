<?php

use Illuminate\Foundation\Application;
use Illuminate\Log\Events\MessageLogged;
use Tests\Fixtures\FixtureModuleServiceProvider;

function fixtureModule(array $overrides = []): array
{
    return array_merge([
        'name' => 'Fixture',
        'title' => 'Fixture',
        'description' => 'Test fixture module.',
        'enabled' => true,
        'provider' => FixtureModuleServiceProvider::class,
    ], $overrides);
}

it('registers the provider of an enabled module', function () {
    $this->rebootApplication(function (Application $app): void {
        $app['config']->set('modules.modules', ['fixture' => fixtureModule()]);
    });

    expect($this->app->bound('fixture-module.registered'))->toBeTrue();
});

it('does not register the provider of a disabled module', function () {
    $this->rebootApplication(function (Application $app): void {
        $app['config']->set('modules.modules', ['fixture' => fixtureModule(['enabled' => false])]);
    });

    expect($this->app->bound('fixture-module.registered'))->toBeFalse();
});

it('skips a module whose provider class is missing and logs a warning', function () {
    $logged = [];

    $this->rebootApplication(function (Application $app) use (&$logged): void {
        $app['config']->set('modules.modules', [
            'broken' => fixtureModule(['provider' => 'Modules\\Missing\\Providers\\MissingServiceProvider']),
            'fixture' => fixtureModule(),
        ]);

        $app['events']->listen(MessageLogged::class, function (MessageLogged $event) use (&$logged): void {
            $logged[] = $event;
        });
    });

    expect($this->app->bound('fixture-module.registered'))->toBeTrue()
        ->and($logged)->toHaveCount(1)
        ->and($logged[0]->level)->toBe('warning')
        ->and($logged[0]->message)->toContain('Module [broken] was skipped');
});
