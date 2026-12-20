<?php

use App\Models\User;
use App\Support\ModuleRegistry;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->skipIfModuleDisabled('blade');
});

it('redirects guests to the login page', function () {
    $this->get(route('demo.blade.index'))->assertRedirect(route('login'));
});

it('renders every demo section on the index page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('demo.blade.index'))
        ->assertOk()
        ->assertSee('Low stock')
        ->assertSee('Orders today')
        ->assertSee('৳ 1,250.50')
        ->assertSee('Hello Module is on.')
        ->assertSee('On the way');
});

it('escapes untrusted HTML in {{ }} echoes', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('demo.blade.index'))
        ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', escape: false)
        ->assertDontSee('<script>alert("xss")</script>', escape: false);
});

it('renders the classic layout with yielded sections and @parent', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('demo.blade.classic'))
        ->assertOk()
        ->assertSeeInOrder(['Classic layout with template inheritance', 'This child view only fills sections', 'This note comes from the layout.', 'Added by the child view with @parent.']);
});

it('merges caller attributes into the anonymous alert component', function () {
    $html = Blade::render('<x-blade::alert type="success" class="extra" id="a1">Saved</x-blade::alert>');

    expect($html)->toContain('id="a1"')
        ->toContain('extra')
        ->toContain('bg-green-50')
        ->toContain('Saved');
});

it('colors the stat card trend and skips rendering without a label', function () {
    expect(Blade::render('<x-blade::stat-card label="Refunds" :value="3" :change="-4" />'))
        ->toContain('text-red-600')
        ->toContain('-4%');

    expect(trim(Blade::render('<x-blade::stat-card label="" :value="0" />')))->toBe('');
});

it('reports a disabled module through @moduleEnabled', function () {
    config(['modules.modules.hello-module.enabled' => false]);
    app()->forgetInstance(ModuleRegistry::class);

    expect(Blade::render("@moduleEnabled('hello-module') on @else off @endmoduleEnabled"))->toContain('off');
});

it('removes its routes when the module is disabled', function () {
    $this->rebootWithModulesDisabled('blade');

    expect(Route::has('demo.blade.index'))->toBeFalse();
});
