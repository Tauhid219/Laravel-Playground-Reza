# Hello Module

> Module `HelloModule` · slug `hello-module` · live demo: `/demo/hello-module`

## 1. What it is

The smallest module that uses every part of the hand-built module system: a route and controller, a namespaced view, a migration, a model with its factory, a seeder, a config file, translations, a Livewire component and feature tests. Its only job is to prove the pipeline works. Use it as a template when you're unsure how a piece fits.

## 2. When to use it in real projects

The pattern, not the feature: when a Laravel app grows past a handful of features, grouping each feature's routes, models, views, migrations and tests in one folder makes it easy to find, move, disable or delete a feature as a unit. Large apps and package authors use exactly these provider calls.

## 3. Files involved

| File | Role |
|---|---|
| `config/modules.php` → `'hello-module'` | Registers the module (flip `enabled` to switch it off) |
| `modules/HelloModule/Providers/HelloModuleServiceProvider.php` | Routes, views, migrations, translations, config, Livewire namespace |
| `modules/HelloModule/Routes/web.php` | `GET /demo/hello-module` → `demo.hello-module.index` |
| `modules/HelloModule/Http/Controllers/HelloModuleController.php` | Reads greetings, renders `hello-module::index` |
| `modules/HelloModule/Database/Migrations/…_create_hello_greetings_table.php` | `hello_greetings` table |
| `modules/HelloModule/Models/Greeting.php` | Model with `#[Table]`, `#[Fillable]`, `#[UseFactory]` |
| `modules/HelloModule/Database/Factories/GreetingFactory.php` | Factory with an explicit `$model` |
| `modules/HelloModule/Database/Seeders/HelloModuleSeeder.php` | 5 greetings, found by `DatabaseSeeder` by convention |
| `modules/HelloModule/Config/hello-module.php` | `config('hello-module.greetings_shown')` |
| `modules/HelloModule/Resources/lang/en/messages.php` | `__('hello-module::messages.wave')` |
| `modules/HelloModule/Livewire/WaveCounter.php` + `Resources/views/livewire/wave-counter.blade.php` | `<livewire:hello-module::wave-counter />` |
| `modules/HelloModule/Resources/views/index.blade.php` | Demo page, uses the shared `<x-demo-page>` component |
| `modules/HelloModule/Tests/Feature/HelloModuleTest.php` | Pipeline tests, including the disabled state |

## 4. How to implement it in a normal (non-modular) Laravel project

In a normal app, every piece goes to Laravel's default folder and nothing needs registering:

1. `php artisan make:model Greeting -mfs` creates the model, migration, factory and seeder in `app/Models` and `database/`. Factory discovery works by convention, so no `#[UseFactory]` is needed.
2. Add `message` and `author` columns to the migration, run `php artisan migrate`.
3. `php artisan make:controller GreetingController --invokable`, query `Greeting::latest()->limit(10)->get()` and return `view('greetings.index', ...)`.
4. Add `Route::get('/greetings', GreetingController::class)->middleware(['auth', 'verified'])->name('greetings.index');` to `routes/web.php`.
5. Create `resources/views/greetings/index.blade.php`.
6. `php artisan make:livewire wave-counter --class` and use `<livewire:wave-counter />`.
7. Call `GreetingSeeder` from `DatabaseSeeder::run()`.

The modular version needs the service provider only because none of these folders are Laravel's defaults.

## 5. Artisan commands

```bash
php artisan make:module HelloModule                       # how this module was started
php artisan make:migration create_hello_greetings_table --path=modules/HelloModule/Database/Migrations
php artisan make:livewire hello-module::wave-counter --class   # writes into the module (fix render(), see below)
php artisan db:seed --class="Modules\HelloModule\Database\Seeders\HelloModuleSeeder"
php artisan route:list --path=demo/hello-module
php artisan test modules/HelloModule
```

## 6. Common mistakes and gotchas

- **Factory not found** (`Class "Database\Factories\Modules\HelloModule\Models\GreetingFactory" not found`): `HasFactory` guesses the factory from the model's namespace. Add `#[UseFactory(...)]` or override `newFactory()`.
- **`make:migration` without `--path`** writes into `database/migrations`, outside the module. It still runs, but it won't disappear with the module.
- **`make:livewire` writes a broken view name** into `render()` for module components. Replace it with `view('hello-module::livewire.wave-counter')`.
- **Disabling doesn't drop tables.** With `enabled => false` the migration is no longer loaded, but `hello_greetings` stays in the database. `migrate:rollback` can't roll it back either while the module is off, because Laravel no longer sees the file.
- **Name your tables with a module prefix** (`hello_`). All modules share one database.
- **Config cache:** after `php artisan config:cache`, flipping `enabled` does nothing until `php artisan config:clear`.

## 7. Official docs

- Package development (`loadRoutesFrom`, `loadViewsFrom`, `loadMigrationsFrom`, `loadTranslationsFrom`, `mergeConfigFrom`): https://laravel.com/docs/13.x/packages
- Factories: https://laravel.com/docs/13.x/eloquent-factories
- Livewire components: https://livewire.laravel.com/docs/components
