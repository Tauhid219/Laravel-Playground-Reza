# Laravel Playground

A single Laravel 13 application that demonstrates the major Laravel features, each in its own self-contained, well-commented module under `modules/`. Open the dashboard, pick a feature, try the live demo, then read the key files listed on its card.

The module system itself is hand-built (no modules package) and documented in [docs/modular-architecture.md](docs/modular-architecture.md).

## Stack

Laravel 13 · PHP 8.3 · Livewire 4 · Flux UI · Tailwind CSS 4 · Fortify (auth) · Pest 4 · MySQL/MariaDB

## Setup (Windows + XAMPP)

Requirements: XAMPP (PHP 8.3+, MariaDB/MySQL), Composer, Node.js, and [Mailpit](https://mailpit.axllent.org/) for local mail.

```bash
git clone https://github.com/Tauhid219/Laravel-Playground-Reza.git
cd Laravel-Playground-Reza

composer install
npm install
cp .env.example .env
php artisan key:generate
```

1. Start Apache/MySQL in the XAMPP control panel and create the database `laravel_playground_reza` (phpMyAdmin or `CREATE DATABASE laravel_playground_reza;`). Adjust the `DB_*` values in `.env` if yours differ.
2. Build the schema and demo data:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Start Mailpit (SMTP `127.0.0.1:1025`, inbox at http://127.0.0.1:8025).
4. Run the app:
   ```bash
   composer run dev        # server + queue worker + Vite together
   # or: php artisan serve  (then npm run dev in another terminal)
   ```
5. Open http://127.0.0.1:8000 and log in.

When a feature needs them: `php artisan queue:work` and `php artisan schedule:work`, each in its own terminal (no Supervisor or cron on local Windows).

## Demo accounts

All created by `Database\Seeders\DemoUserSeeder`. Password for all: **`password`**

| Email | Intended role |
|---|---|
| `admin@playground.test` | admin |
| `editor@playground.test` | editor |
| `user@playground.test` | user |

Roles are attached in Phase 4 (Auth & Authorization). Until then the three accounts have the same access.

## Project layout

```
app/                     shared core: User, Fortify actions, ModuleServiceProvider, ModuleRegistry
config/modules.php       the module registry: one entry per module, with an enabled flag
modules/{Module}/        one feature each: Providers, Routes, Http, Models, Database, Resources, Tests, README.md
stubs/module/            templates used by php artisan make:module
docs/                    architecture notes
```

## Modules

| Module | Demo | What it shows |
|---|---|---|
| [Core](modules/Core/README.md) | `/dashboard` | Feature dashboard and menu built from `config/modules.php` |
| [HelloModule](modules/HelloModule/README.md) | `/demo/hello-module` | The full module pipeline: route, view, migration, factory, seeder, Livewire, tests |
| [Routing](modules/Routing/README.md) | `/demo/routing` | Named routes, groups, parameters, constraints, model binding, redirects, fallback |
| [Controllers](modules/Controllers/README.md) | `/demo/controllers` | Resource, invokable and plain controllers, DI, controller middleware |
| [Blade](modules/Blade/README.md) | `/demo/blade` | Layouts (component vs `@extends`), components, slots, directives, custom directives |
| [LivewireBasics](modules/LivewireBasics/README.md) | `/demo/livewire-basics` | Properties, actions, validation, events; the same form as a controller and as Livewire |
| [Validation](modules/Validation/README.md) | `/demo/validation` | Form Requests, built-in/conditional/array rules, custom rule, error display |

## Everyday commands

```bash
php artisan make:module Blog --description="..."   # new module skeleton + registry entry
php artisan test                                    # all tests (app + modules)
php artisan test modules/HelloModule                # one module
php artisan migrate:fresh --seed                    # rebuild the local database
vendor/bin/pint --dirty                             # format changed PHP files
```

To switch a module off, set `'enabled' => false` for it in `config/modules.php`.
