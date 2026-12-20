<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Modules\Routing\Models\Article;

beforeEach(function () {
    $this->skipIfModuleDisabled('routing');
    $this->actingAs(User::factory()->create());
});

it('redirects guests to the login page', function () {
    auth()->logout();

    $this->get(route('demo.routing.index'))->assertRedirect(route('login'));
});

it('renders the index with links built from named routes', function () {
    $article = Article::factory()->create();

    $this->get(route('demo.routing.index'))
        ->assertOk()
        ->assertSee(route('demo.routing.numbers', 42))
        ->assertSee(route('demo.routing.articles.by-slug', $article));
});

it('builds nested group URLs and names from the module group', function () {
    expect(route('demo.routing.admin.reports', absolute: false))->toBe('/demo/routing/admin/reports');

    $this->get(route('demo.routing.admin.reports'))
        ->assertOk()
        ->assertSee('demo.routing.admin.reports');
});

it('serves a Route::view page and a permanent redirect', function () {
    $this->get(route('demo.routing.about'))->assertOk()->assertSee('Route::view()');

    $this->get(route('demo.routing.old-home'))->assertStatus(301)->assertRedirect('/demo/routing');
});

it('passes a numeric parameter to the controller', function () {
    $this->get(route('demo.routing.numbers', 42))->assertOk()->assertSee('42');
});

it('falls back to a 404 when a parameter fails its constraint', function (string $url) {
    $this->get($url)->assertNotFound()->assertSee('No route matched');
})->with([
    'not a number' => '/demo/routing/numbers/abc',
    'not in whereIn list' => '/demo/routing/categories/cooking',
    'regex mismatch' => '/demo/routing/orders/abc-123',
    'unknown path' => '/demo/routing/does-not-exist',
]);

it('uses the default value when the optional parameter is missing', function () {
    $this->get(route('demo.routing.greet'))->assertOk()->assertSee('Hello, guest!');
    $this->get(route('demo.routing.greet', 'Reza'))->assertOk()->assertSee('Hello, Reza!');
});

it('resolves articles by id and by slug through implicit binding', function () {
    $article = Article::factory()->create(['title' => 'Bound article']);

    $this->get(route('demo.routing.articles.show', $article))->assertOk()->assertSee('Bound article');

    $this->get(route('demo.routing.articles.by-slug', $article))
        ->assertOk()
        ->assertSee('Bound article')
        ->assertSee('slug');
});

it('redirects with a message when an implicitly bound article is missing', function () {
    $this->get('/demo/routing/articles/999999')
        ->assertRedirect(route('demo.routing.index'))
        ->assertSessionHas('status');
});

it('only binds published articles through the explicit binding', function () {
    $published = Article::factory()->create(['title' => 'Published one']);
    $draft = Article::factory()->draft()->create();

    $this->get(route('demo.routing.published', $published->slug))->assertOk()->assertSee('Published one');
    $this->get(route('demo.routing.published', $draft->slug))->assertNotFound();
});

it('removes its routes when the module is disabled', function () {
    $this->rebootWithModulesDisabled('routing');

    expect(Route::has('demo.routing.index'))->toBeFalse();
});
