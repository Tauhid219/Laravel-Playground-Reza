# Core: Feature Dashboard

> Module `Core` · slug `core` · page: `/dashboard` · **required** (cannot be disabled)

## 1. What it is

The home page after login. It shows one card per enabled demo module (title, description, key files, "Live demo" button), built entirely from `config/modules.php` through `App\Support\ModuleRegistry`. The sidebar's "Modules" menu is built from the same source.

## 2. When to use it in real projects

Any app where the menu or the home page should follow a list of features you can switch on and off: admin panels with optional sections, SaaS plans that unlock modules, internal tools that grow over time. Keep the list in one place (config or database) and render from it, instead of hard-coding links in several views.

## 3. Files involved

| File | Role |
|---|---|
| `modules/Core/Providers/CoreServiceProvider.php` | Loads the route (no `/demo` prefix) and the `core::` views |
| `modules/Core/Routes/web.php` | `GET /dashboard` → name `dashboard` |
| `modules/Core/Http/Controllers/DashboardController.php` | Invokable controller, injects `ModuleRegistry` |
| `modules/Core/Resources/views/dashboard.blade.php` | Cards built with Flux (`flux:card`, `flux:button`, `flux:icon`) |
| `modules/Core/Tests/Feature/DashboardTest.php` | Cards appear for enabled modules, disappear for disabled ones |
| `app/Support/ModuleRegistry.php` | **Shared core.** Reads `config/modules.php` |
| `resources/views/layouts/app/sidebar.blade.php` | **Shared core.** "Modules" menu group |

**Why some of it stays in `app/`:** the registry is used by the central provider, the seeder and the layout, not only by the dashboard. If it lived in `modules/Core`, everything else would depend on a module. The layout belongs to the starter kit's shared UI.

**Why Core is required:** Fortify redirects to `/dashboard` after login (`config/fortify.php` → `home`). If Core could be disabled, login would land on a 404.

## 4. How to implement it in a normal (non-modular) Laravel project

1. Create `config/features.php` returning an array of features (`title`, `description`, `route`, `enabled`).
2. Add a route: `Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');`
3. Create the controller: `php artisan make:controller DashboardController --invokable`, and return `view('dashboard', ['features' => collect(config('features'))->where('enabled', true)])`.
4. Loop over `$features` in `resources/views/dashboard.blade.php` and render a card per item.
5. Use `Route::has($name)` before `route($name)` if a feature's route might not exist.

## 5. Artisan commands

```bash
php artisan route:list --name=dashboard     # see where the route comes from
php artisan test modules/Core               # this module's tests
php artisan config:show modules             # the registry as Laravel sees it
```

## 6. Common mistakes and gotchas

- **Calling `route()` for a name that doesn't exist throws** `RouteNotFoundException` and breaks the whole page. Check `Route::has()` first.
- **Config caching:** after `php artisan config:cache`, edits to `config/modules.php` are ignored until you run `php artisan config:clear`.
- **Two routes named `dashboard`:** if you leave the old `Route::view('dashboard', ...)` in `routes/web.php`, the one registered last wins silently. It was removed from `routes/web.php` for that reason.
- Don't import a module's classes into the dashboard. Read metadata from the registry instead, so the dashboard keeps working when a module is removed.

## 7. Official docs

- Controllers (single action): https://laravel.com/docs/13.x/controllers#single-action-controllers
- Views from packages (`loadViewsFrom`): https://laravel.com/docs/13.x/packages#views
- Flux card: https://fluxui.dev/components/card
