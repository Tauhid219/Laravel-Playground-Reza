# Controllers

> Module `Controllers` · slug `controllers` · live demo: `/demo/controllers`

## 1. What it is

Controllers group request-handling logic into classes. This module shows a **resource controller** (the 7 CRUD actions for notes, from one `Route::resource()` line), an **invokable** (single action) controller, a **plain controller** whose routes are grouped with `Route::controller()`, constructor and method **dependency injection**, and **controller middleware** via `HasMiddleware`.

## 2. When to use it in real projects

- Resource controller: any model with list/create/show/edit/delete screens.
- Invokable controller: one action that doesn't fit the 7 resource verbs (`ExportInvoicesController`, `DashboardController`).
- Plain controller + `Route::controller()`: a handful of related pages (`PageController@about`, `@contact`).
- Keep controllers thin: validation in Form Requests, business logic in services (like `NoteStatistics`).

## 3. Files involved

| File | Role |
|---|---|
| `modules/Controllers/Routes/web.php` | `Route::resource`, `Route::controller` group, invokable route |
| `modules/Controllers/Http/Controllers/NoteController.php` | Resource controller + `HasMiddleware` |
| `modules/Controllers/Http/Controllers/NoteStatsController.php` | Invokable, constructor-injected service |
| `modules/Controllers/Http/Controllers/PageController.php` | Plain controller, method injection of `Router` |
| `modules/Controllers/Services/NoteStatistics.php` | Service autowired by the container |
| `modules/Controllers/Http/Requests/StoreNoteRequest.php`, `UpdateNoteRequest.php` | Validation for store/update |
| `modules/Controllers/Models/Note.php` + `Database/...` | `controllers_notes` table, factory, seeder |
| `modules/Controllers/Resources/views/notes/*.blade.php` | index, create, edit, show (+ shared form with `@method('PUT')`), stats |
| `modules/Controllers/Tests/Feature/ControllersTest.php` | Every resource action, middleware header, invokable, route list |

## 4. How to implement it in a normal (non-modular) Laravel project

```bash
php artisan make:model Note -m
php artisan make:controller NoteController --resource --model=Note --requests
php artisan make:controller NoteStatsController --invokable
php artisan make:controller PageController
```

```php
// routes/web.php
Route::resource('notes', NoteController::class);                 // 7 routes, names notes.*
Route::get('notes-stats', NoteStatsController::class)->name('notes.stats');
Route::controller(PageController::class)->group(function () {
    Route::get('/about', 'about')->name('about');
});
```

Controller middleware (Laravel 11+):

```php
class NoteController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('throttle:10,1', only: ['store'])];
    }
}
```

Forms for update/delete need `@csrf` and `@method('PUT')` / `@method('DELETE')`.

## 5. Artisan commands

```bash
php artisan make:controller NoteController --resource --model=Note --requests
php artisan make:controller Api/NoteController --api        # no create/edit
php artisan make:controller NoteStatsController --invokable
php artisan route:list --name=demo.controllers               # see the 7 resource routes
php artisan test modules/Controllers
```

## 6. Common mistakes and gotchas

- **`$this->middleware()` in the constructor** no longer exists on the base controller since Laravel 11. Implement `HasMiddleware`.
- **Forgetting `@method('PUT')`:** the form POSTs and you get "405 Method Not Allowed".
- **`$request->all()` in `create()`/`update()`** lets users send extra columns. Use `$request->validated()`.
- **Not redirecting after POST:** refreshing the page resubmits the form. Use Post/Redirect/Get.
- **Custom routes after `Route::resource`** like `notes/export` can be swallowed by `notes/{note}`. Register them before the resource, or use a different path (as `notes-stats` does).
- **Fat controllers:** if a method needs 30 lines of queries, move them to a service or action class.
- `Route::apiResource()` leaves out `create` and `edit`, which only return HTML forms.

## 7. Official docs

- Controllers: https://laravel.com/docs/13.x/controllers
- Resource controllers: https://laravel.com/docs/13.x/controllers#resource-controllers
- Controller middleware: https://laravel.com/docs/13.x/controllers#controller-middleware
