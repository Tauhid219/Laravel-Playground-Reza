<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;
use Modules\HelloModule\Database\Seeders\HelloModuleSeeder;
use Modules\HelloModule\Models\Greeting;

/*
 * Proves the whole module pipeline: route, view, migration, factory, seeder,
 * Livewire component, config, translations, and enable/disable.
 */

beforeEach(fn () => $this->skipIfModuleDisabled('hello-module'));

it('redirects guests to the login page', function () {
    $this->get(route('demo.hello-module.index'))->assertRedirect(route('login'));
});

it('lists greetings stored by the module migration, newest first', function () {
    Greeting::factory()->create(['message' => 'Older greeting', 'created_at' => now()->subDay()]);
    Greeting::factory()->create(['message' => 'Newer greeting']);

    $this->actingAs(User::factory()->create())
        ->get(route('demo.hello-module.index'))
        ->assertOk()
        ->assertSeeInOrder(['Newer greeting', 'Older greeting']);
});

it('limits the list to the configured number of greetings', function () {
    config(['hello-module.greetings_shown' => 2]);
    Greeting::factory()->create(['message' => 'Too old to show', 'created_at' => now()->subDay()]);
    Greeting::factory()->count(2)->create();

    $this->actingAs(User::factory()->create())
        ->get(route('demo.hello-module.index'))
        ->assertOk()
        ->assertDontSee('Too old to show');
});

it('seeds greetings through the module seeder', function () {
    $this->seed(HelloModuleSeeder::class);

    expect(Greeting::query()->count())->toBe(5)
        ->and(Greeting::query()->where('author', 'HelloModule')->exists())->toBeTrue();
});

it('counts waves in the module Livewire component', function () {
    Livewire::test('hello-module::wave-counter')
        ->assertSee('Nobody has waved yet.')
        ->call('wave')
        ->call('wave')
        ->assertSet('waves', 2)
        ->assertSee('You waved 2 times.');
});

it('removes its route, views, menu entry and dashboard card when disabled', function () {
    $this->rebootWithModulesDisabled('hello-module');

    expect(Route::has('demo.hello-module.index'))->toBeFalse()
        ->and(View::exists('hello-module::index'))->toBeFalse();

    $this->actingAs(User::factory()->make())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Hello Module');
});
