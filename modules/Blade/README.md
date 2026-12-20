# Blade

> Module `Blade` · slug `blade` · live demo: `/demo/blade`

## 1. What it is

Blade is Laravel's template engine: views are compiled to plain PHP and cached. This module shows **component layouts** vs **classic `@extends` layouts**, **anonymous** and **class-based components**, props, default and named **slots**, `$attributes` merging, escaped vs raw echo, loops with `$loop`, conditionals, form helpers (`@selected`, `@checked`, `@disabled`), `@push`/`@stack`/`@once`, and two **custom directives** (`@bdt`, `@moduleEnabled`). Each demo shows its source next to the result.

## 2. When to use it in real projects

Every server-rendered page. Make a component for anything you repeat (buttons, cards, alerts, form fields). Use a class component when it needs logic. Prefer component layouts in new code; you'll still meet `@extends` in older projects. Add custom directives sparingly: they are global and hide logic.

## 3. Files involved

| File | Role |
|---|---|
| `modules/Blade/Providers/BladeServiceProvider.php` | `anonymousComponentPath`, `componentNamespace`, `Blade::directive`, `Blade::if` |
| `modules/Blade/View/Components/StatCard.php` | Class component: props, a method, `shouldRender()` |
| `modules/Blade/Resources/views/class-components/stat-card.blade.php` | Its view |
| `modules/Blade/Resources/views/components/alert.blade.php` | Anonymous component: `@props`, named slot, `$attributes->merge` |
| `modules/Blade/Resources/views/components/section.blade.php` | Anonymous component used to lay out the demo |
| `modules/Blade/Resources/views/layouts/classic.blade.php` | Classic layout: `@yield`, `@section ... @show` |
| `modules/Blade/Resources/views/classic.blade.php` | Child view: `@extends`, `@section`, `@parent` |
| `modules/Blade/Resources/views/index.blade.php` | All the directive demos |
| `modules/Blade/Resources/snippets/*.txt` | Source shown under each demo |
| `modules/Blade/Tests/Feature/BladeTest.php` | Rendering, escaping, components, layouts |

## 4. How to implement it in a normal (non-modular) Laravel project

No registration is needed for the default folders:

```bash
php artisan make:component Alert --view     # anonymous: resources/views/components/alert.blade.php → <x-alert>
php artisan make:component StatCard         # class: app/View/Components/StatCard.php → <x-stat-card>
```

Custom directives go in `AppServiceProvider::boot()`:

```php
Blade::directive('bdt', fn (string $expression) => "<?php echo '৳ '.number_format({$expression}, 2); ?>");
Blade::if('admin', fn () => auth()->user()?->isAdmin());   // @admin ... @endadmin
```

Classic layout: `resources/views/layouts/app.blade.php` with `@yield('content')`, child starts with `@extends('layouts.app')`.
Component layout: `resources/views/components/layouts/app.blade.php` with `{{ $slot }}`, used as `<x-layouts.app>`.

## 5. Artisan commands

```bash
php artisan make:component Alert --view
php artisan make:component StatCard
php artisan view:clear       # after changing a custom directive (compiled views are cached)
php artisan view:cache       # production: precompile every view
php artisan test modules/Blade
```

## 6. Common mistakes and gotchas

- **`{!! $userInput !!}` is an XSS hole.** Use `{{ }}` unless the HTML is yours.
- **Directives inside strings are still compiled.** `{{ __('Use @extends here') }}` breaks the view, because Blade compiles `@extends` before it compiles the echo. Write `@@extends` to print a literal `@extends`. The same goes for `<x-...>` tags inside strings. (Both hit this module while it was being built.)
- **Content outside `@section` in a child view is silently dropped.** `@extends` must be the first line.
- **Custom directive changes don't show up** until `php artisan view:clear`, because `Blade::directive` output is compiled into cached views.
- **`Blade::directive` receives a string**, not a value: `"<?php echo strtoupper({$expression}); ?>"`, not `strtoupper($expression)`.
- **Forgetting `$attributes->merge()`** in a component means `class`/`id` passed by the caller are lost.
- **Same name for a class and an anonymous component:** Blade looks for the class first, so the anonymous file is silently ignored. Keep class component views outside the anonymous folder (here: `class-components/`) so nobody edits the wrong file.
- Props declared in `@props` don't appear in `$attributes`; undeclared attributes do.

## 7. Official docs

- Blade: https://laravel.com/docs/13.x/blade
- Components: https://laravel.com/docs/13.x/blade#components
- Extending Blade: https://laravel.com/docs/13.x/blade#extending-blade
