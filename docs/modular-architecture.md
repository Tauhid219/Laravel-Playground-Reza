# The hand-built module system

This project splits every feature into a self-contained module under `modules/`, without a modules package. This page explains every moving part, so you can rebuild it in another project or debug it here.

```
composer.json (PSR-4 "Modules\\" => "modules/")
        │
config/modules.php ──► App\Support\ModuleRegistry (singleton)
        │                     │
        ▼                     ├──► Core dashboard cards + sidebar menu
App\Providers\ModuleServiceProvider   ├──► DatabaseSeeder (module seeders)
   (only module entry in bootstrap/providers.php)
        │ $this->app->register(...) for each enabled module
        ▼
Modules\{Name}\Providers\{Name}ServiceProvider
   loadRoutesFrom · loadViewsFrom · loadMigrationsFrom
   loadTranslationsFrom · mergeConfigFrom · Livewire::addNamespace
```

## 1. Autoloading

`composer.json`:

```json
"autoload": {
    "psr-4": {
        "App\\": "app/",
        "Modules\\": "modules/"
    }
}
```

PSR-4 maps a namespace prefix to a folder: `Modules\HelloModule\Models\Greeting` → `modules/HelloModule/Models/Greeting.php`. Run `composer dump-autoload` once after adding the mapping. New classes inside `modules/` then load without further steps.

Autoloading only makes classes *loadable*. Laravel still doesn't know a module exists until its service provider is registered.

## 2. The registry: `config/modules.php`

One entry per module, keyed by slug:

```php
'hello-module' => [
    'name' => 'HelloModule',          // folder + namespace
    'title' => 'Hello Module',        // card / menu title
    'description' => '...',           // card text
    'icon' => 'hand-raised',          // Heroicon for the sidebar
    'enabled' => true,                // the on/off switch
    'provider' => HelloModuleServiceProvider::class,
    'key_files' => ['modules/HelloModule/...'],
],
```

`'required' => true` (only on Core) means "always on, ignore `enabled`".

Nothing reads this array directly except `App\Support\ModuleRegistry`. It offers `all()`, `enabled()`, `demos()` (enabled minus required), `isEnabled($slug)` and `seederFor($slug)`. Keeping the rules in one class means the provider, dashboard, menu and seeder can never disagree about which modules are on.

## 3. The central provider

`app/Providers/ModuleServiceProvider.php` is the only module-related entry in `bootstrap/providers.php`. In `register()` it:

1. binds `ModuleRegistry` as a singleton, built from `config('modules.modules')`;
2. loops over `enabled()` modules and calls `$this->app->register($provider)`.

`$this->app->register()` is the runtime equivalent of listing a provider in `bootstrap/providers.php`: the module provider's `register()` runs immediately, and its `boot()` runs when the application boots.

**Fault isolation:** if a provider class doesn't exist (a typo, a deleted folder), the module is skipped and a warning is logged (`storage/logs/laravel.log`). The rest of the app keeps working. An exception thrown *inside* a module provider's `boot()` is not caught. That's a real bug and should surface.

## 4. A module provider

Generated from `stubs/module/provider.stub`. Each call is the same API Laravel packages use:

| Call | Effect | Used as |
|---|---|---|
| `mergeConfigFrom($file, 'hello-module')` | Loads module config (in `register()`) | `config('hello-module.greetings_shown')` |
| `Route::middleware([...])->prefix('demo/hello-module')->name('demo.hello-module.')->group(fn () => $this->loadRoutesFrom($file))` | Routes, with a shared prefix, name prefix and middleware | `route('demo.hello-module.index')` |
| `loadViewsFrom($dir, 'hello-module')` | View namespace | `view('hello-module::index')` |
| `loadMigrationsFrom($dir)` | Adds the folder to `php artisan migrate` | — |
| `loadTranslationsFrom($dir, 'hello-module')` | Translation namespace | `__('hello-module::messages.wave')` |
| `Livewire::addNamespace('hello-module', classNamespace: ..., classPath: ..., classViewPath: ...)` | Livewire 4 component namespace | `<livewire:hello-module::wave-counter />` |

Default middleware for demo routes: `web`, `auth`, `verified`. A module can change this in its own provider. The API module (Phase 7), for example, will use `api`.

## 5. Factories

`HasFactory` finds a model's factory by namespace convention: `App\Models\Post` → `Database\Factories\PostFactory`. For `Modules\HelloModule\Models\Greeting` it would look for `Database\Factories\Modules\HelloModule\Models\GreetingFactory`, which doesn't exist. Point it at the right class:

```php
#[UseFactory(GreetingFactory::class)]      // Laravel 12+
class Greeting extends Model { use HasFactory; }
```

or, on any version:

```php
protected static function newFactory(): GreetingFactory
{
    return GreetingFactory::new();
}
```

The factory also guesses its model by name, so set `protected $model = Greeting::class;` on it.

## 6. Seeders

`Database\Seeders\DatabaseSeeder` runs `DemoUserSeeder` (shared core), then, for each enabled module, `Modules\{Name}\Database\Seeders\{Name}Seeder` if that class exists. Adding a module never means editing `DatabaseSeeder`. Disabled modules aren't seeded: their migrations didn't run, so their tables may not exist.

## 7. Tests

- `phpunit.xml` has a `Modules` testsuite with `<directory>modules/*/Tests</directory>`, so `php artisan test` runs every module's tests.
- `tests/Pest.php` binds `../modules/*/Tests` to `Tests\TestCase` + `RefreshDatabase`. Without that, module tests would run without a Laravel application.
- Helpers in `tests/TestCase.php`:
  - `$this->skipIfModuleDisabled('slug')`: put it in `beforeEach`, so a disabled module's tests are skipped instead of failing.
  - `$this->rebootWithModulesDisabled('slug')`: boots a fresh app with the module switched off, to assert it disappears. Providers register during boot, so changing config inside a running test is too late. The fresh app has an empty in-memory database, so use `User::factory()->make()` there.

```bash
php artisan test                          # everything
php artisan test --testsuite=Modules      # all modules
php artisan test modules/HelloModule      # one module
```

## 8. Adding a module: checklist

1. `php artisan make:module Blog --description="One line for the dashboard"`. Creates `modules/Blog` and adds `'blog'` to `config/modules.php`.
2. Edit `key_files` and `icon` in `config/modules.php`.
3. Migrations: `php artisan make:migration create_blog_posts_table --path=modules/Blog/Database/Migrations`. Prefix table names with the module.
4. Models go in `modules/Blog/Models` with `#[UseFactory]`. Factories go in `modules/Blog/Database/Factories` with `$model` set.
5. Livewire: `php artisan make:livewire blog::post-list --class`, then fix the view name in `render()` to `view('blog::livewire.post-list')`.
6. Build the demo in `Routes/web.php`, the controller and `Resources/views/index.blade.php`.
7. Write tests in `modules/Blog/Tests/Feature`, then fill in `modules/Blog/README.md`.
8. Run `php artisan migrate:fresh --seed` and `php artisan test`, then commit `feat(module-blog): ...`.

## 9. Disabling a module

Set `'enabled' => false` in `config/modules.php` (then `php artisan config:clear` if config is cached). Its provider isn't registered, so:

- its routes, views, translations, config and Livewire components don't exist;
- its dashboard card and sidebar entry disappear (both come from `ModuleRegistry::demos()`);
- its seeder is skipped and its tests are skipped;
- its migrations are not loaded. **Existing tables are not dropped**, and `migrate:rollback` can't roll them back while the module is off. Roll back first if you want the tables gone.

Core is `required` and cannot be disabled, because it owns `/dashboard`, Fortify's post-login page.

## 10. Module boundaries

- A module must not `use` another module's classes. Modules communicate through events, interfaces bound in the container, or the shared core.
- **Shared core (stays in `app/` and `resources/`):** the `User` model, Fortify auth, layouts and shared Blade components (`<x-demo-page>`), global middleware, `ModuleServiceProvider` and `ModuleRegistry`.
- Where a later phase breaks a boundary for teaching purposes, the code says so in a comment.
