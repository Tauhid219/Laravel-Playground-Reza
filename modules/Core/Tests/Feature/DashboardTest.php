<?php

use App\Models\User;
use Illuminate\Foundation\Application;
use Tests\Fixtures\FixtureModuleServiceProvider;

/*
 * The starter kit's tests/Feature/DashboardTest.php still covers guest
 * redirects and basic access; these tests cover the module cards.
 */

/**
 * Replace config/modules.php with Core plus one fixture demo module whose
 * only route is demo.fixture.index.
 */
function bootWithFixtureModule(bool $enabled): void
{
    test()->rebootApplication(function (Application $app) use ($enabled): void {
        $app['config']->set('modules.modules.fixture', [
            'name' => 'Fixture',
            'title' => 'Fixture Module Title',
            'description' => 'Fixture module description.',
            'enabled' => $enabled,
            'provider' => FixtureModuleServiceProvider::class,
            'key_files' => ['modules/Fixture/Routes/web.php'],
        ]);
        $app->booted(fn () => $app['router']->get('demo/fixture', fn () => 'fixture')
            ->middleware('web')->name('demo.fixture.index'));
    });
}

it('shows a card for every enabled demo module', function () {
    bootWithFixtureModule(enabled: true);

    $this->actingAs(User::factory()->make())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Fixture Module Title')
        ->assertSee('Fixture module description.')
        ->assertSee('modules/Fixture/Routes/web.php')
        ->assertSee(route('demo.fixture.index'));
});

it('does not show a card for a disabled module', function () {
    bootWithFixtureModule(enabled: false);

    $this->actingAs(User::factory()->make())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Fixture Module Title');
});

it('does not show the required Core module as a card', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('data-module="core"', escape: false);
});
