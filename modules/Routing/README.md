# Routing

> Module `Routing` · slug `routing` · live demo: `/demo/routing`

## 1. What it is

Routes map a URL and HTTP method to code. This module shows named routes, groups, required and optional parameters, parameter constraints (`whereNumber`, `whereIn`, regex), route model binding (implicit by id, custom key, explicit with `Route::bind`), `Route::view`, `Route::redirect`, `missing()` and a fallback route. Every demo page prints the matched route name, URI pattern and parameters.

## 2. When to use it in real projects

Always. Name every route and build links with `route()`. Constraints stop bad URLs before your code runs. Model binding removes `findOrFail()` boilerplate. Explicit binding fits lookups with extra conditions ("published only", "belongs to this tenant"). A fallback route gives a friendly 404 for a section of the site.

## 3. Files involved

| File | Role |
|---|---|
| `modules/Routing/Routes/web.php` | Every routing feature, commented |
| `modules/Routing/Providers/RoutingServiceProvider.php` | Module group + `Route::bind('publishedArticle', ...)` |
| `modules/Routing/Http/Controllers/RouteDemoController.php` | Receives parameters and bound models |
| `modules/Routing/Models/Article.php` | Model with a `published()` scope (`#[Scope]`) |
| `modules/Routing/Database/...` | `routing_articles` migration, factory (with `draft()` state), seeder |
| `modules/Routing/Resources/views/*.blade.php` | Index (links built with `route()`), result, about, fallback |
| `modules/Routing/Tests/Feature/RoutingTest.php` | One test per routing feature |

## 4. How to implement it in a normal (non-modular) Laravel project

Everything goes in `routes/web.php`:

```php
Route::get('/numbers/{id}', [DemoController::class, 'number'])->whereNumber('id')->name('numbers');
Route::get('/greet/{name?}', fn (string $name = 'guest') => "Hello, {$name}")->name('greet');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');      // by id
Route::get('/articles/by-slug/{article:slug}', [ArticleController::class, 'show']);             // by column
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/reports', ReportController::class)->name('reports');                              // admin.reports
});
Route::view('/about', 'about')->name('about');
Route::redirect('/old-home', '/', 301);
Route::fallback(fn () => response()->view('errors.not-found', status: 404));                       // LAST
```

Explicit binding goes in `AppServiceProvider::boot()`:

```php
Route::bind('publishedArticle', fn (string $value) => Article::published()->where('slug', $value)->firstOrFail());
```

To always bind a model by slug, override `getRouteKeyName()` on the model (or use `#[RouteKey('slug')]`) instead of writing `{article:slug}` in every route.

## 5. Artisan commands

```bash
php artisan route:list --path=demo/routing     # what's registered, with names and actions
php artisan route:list --name=demo.routing.admin
php artisan route:cache                          # production: cache routes (run route:clear after changes)
php artisan test modules/Routing
```

## 6. Common mistakes and gotchas

- **Parameter names, not positions:** `{id}` is passed to `$id`. Rename one and the value disappears.
- **Optional parameter without a default:** `{name?}` needs `string $name = 'guest'` in the method, or Laravel throws.
- **Implicit binding needs matching names:** `{article}` binds only when the argument is `Article $article`. With `{post}` and `Article $article` you get an empty, unsaved model, not an error.
- **Route order:** `/articles/create` must come before `/articles/{article}`, or "create" is treated as an id. Constraints like `whereNumber` avoid the problem.
- **`Route::bind` is global** for that parameter name, across all routes and modules. Use a specific name.
- **Fallback returns 200** unless you set the status: return a 404 explicitly.
- **Hard-coded URLs** (`href="/demo/routing/..."`) break when a prefix changes. Use `route()`.
- **`route:cache`:** after caching, route file changes are ignored until `php artisan route:clear`.

## 7. Official docs

- Routing: https://laravel.com/docs/13.x/routing
- Route model binding: https://laravel.com/docs/13.x/routing#route-model-binding
- URL generation: https://laravel.com/docs/13.x/urls
