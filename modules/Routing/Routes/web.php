<?php

use Illuminate\Support\Facades\Route;
use Modules\Routing\Http\Controllers\RouteDemoController;

/*
|--------------------------------------------------------------------------
| Routing demo routes
|--------------------------------------------------------------------------
|
| RoutingServiceProvider wraps this file in a group:
|   prefix demo/routing · name demo.routing. · middleware web, auth, verified
| So Route::get('numbers/{id}') below is /demo/routing/numbers/{id}, named
| demo.routing.numbers. Run `php artisan route:list --path=demo/routing`.
|
*/

Route::get('/', [RouteDemoController::class, 'index'])->name('index');

// 📘 CONCEPT: Route::view — a route that only returns a view, no controller needed.
// The third argument is data passed to the view.
Route::view('about', 'routing::about', ['source' => 'Route::view()'])->name('about');

// 📘 CONCEPT: Route::redirect — permanent (301) redirect for an old URL. 302 is the default;
// use 301 (or Route::permanentRedirect) only when the move is final, browsers cache it.
Route::redirect('old-home', '/demo/routing', 301)->name('old-home');

/*
| Parameters and constraints
*/

// 📘 CONCEPT: Required parameter + whereNumber — /numbers/abc doesn't match this route
// at all (it falls through to the fallback), so the controller never sees bad input.
Route::get('numbers/{id}', [RouteDemoController::class, 'number'])
    ->whereNumber('id')
    ->name('numbers');

// 📘 CONCEPT: Optional parameter — the "?" makes it optional; the controller argument
// MUST have a default value, otherwise Laravel throws when the segment is missing.
Route::get('greet/{name?}', [RouteDemoController::class, 'greet'])
    ->whereAlpha('name')
    ->name('greet');

// 📘 CONCEPT: whereIn — only the listed values match. Cheaper than validating in the controller.
Route::get('categories/{category}', [RouteDemoController::class, 'category'])
    ->whereIn('category', ['news', 'tips', 'releases'])
    ->name('categories');

// 📘 CONCEPT: where() with a regex for formats that have no helper.
Route::get('orders/{code}', [RouteDemoController::class, 'order'])
    ->where('code', '[A-Z]{3}-[0-9]{3}')
    ->name('orders');

/*
| Route model binding
*/

// 📘 CONCEPT: Implicit binding — the {article} name matches the type-hinted $article argument,
// so Laravel runs Article::findOrFail($id). missing() replaces the default 404 with a redirect.
Route::get('articles/{article}', [RouteDemoController::class, 'article'])
    ->missing(fn () => redirect()
        ->route('demo.routing.index')
        ->with('status', 'That article id does not exist, so missing() redirected you here instead of a 404.'))
    ->name('articles.show');

// 📘 CONCEPT: Custom binding key — {article:slug} looks the model up by the slug column
// instead of the primary key: Article::where('slug', $value)->firstOrFail().
Route::get('articles/by-slug/{article:slug}', [RouteDemoController::class, 'article'])
    ->name('articles.by-slug');

// 📘 CONCEPT: Explicit binding — {publishedArticle} is resolved by the closure registered with
// Route::bind() in RoutingServiceProvider, which only finds published articles.
Route::get('published/{publishedArticle}', [RouteDemoController::class, 'published'])
    ->name('published');

/*
| Nested group
*/

// 📘 CONCEPT: Nested group — prefix and name stack on top of the module's group:
// URL /demo/routing/admin/reports, name demo.routing.admin.reports.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('reports', [RouteDemoController::class, 'adminReports'])->name('reports');
});

// 📘 CONCEPT: Fallback — matched only when no other route does. Registered inside the module
// group, it catches unknown URLs under /demo/routing/* only. An app-wide fallback would go at
// the end of routes/web.php. Fallback routes are always tried last, whatever the file order.
Route::fallback([RouteDemoController::class, 'fallback']);
