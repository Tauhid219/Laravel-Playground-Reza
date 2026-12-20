# Livewire Basics

> Module `LivewireBasics` · slug `livewire-basics` · live demo: `/demo/livewire-basics`

## 1. What it is

Livewire builds interactive UIs in PHP: a component's public properties are its state, its public methods are actions the browser can call, and Livewire re-renders the HTML over AJAX. This module shows properties, `mount()`, `#[Locked]`, actions with parameters, `#[Computed]`, `wire:model` modifiers, real-time validation, `wire:loading`, and events between components, with the **same guestbook form built twice**: once as a classic controller form and once with Livewire, sharing one set of rules.

## 2. When to use it in real projects

- **Livewire:** forms with instant feedback, filters/search that update as you type, modals, anything that would otherwise need a JS framework, in an app that already renders Blade.
- **Classic controller form:** simple forms where a full page reload is fine, pages that must work without JavaScript, and APIs (Livewire is not for JSON APIs).

## 3. Files involved

| File | Role |
|---|---|
| `modules/LivewireBasics/Livewire/Counter.php` + `Resources/views/livewire/counter.blade.php` | Properties, `mount`, `#[Locked]`, actions, `#[Computed]` |
| `modules/LivewireBasics/Livewire/GuestbookForm.php` + view | `wire:model.blur` / `.live`, `rules()`, `updated()` + `validateOnly`, `dispatch()` |
| `modules/LivewireBasics/Livewire/EntryList.php` + view | `#[On('entry-added')]`, computed list, `wire:key` |
| `modules/LivewireBasics/Http/Controllers/GuestbookController.php` | The classic form: Form Request, Post/Redirect/Get |
| `modules/LivewireBasics/Http/Requests/StoreGuestbookEntryRequest.php` | Rules shared by both forms (`entryRules()`) |
| `modules/LivewireBasics/Providers/LivewireBasicsServiceProvider.php` | `Livewire::addNamespace('livewire-basics', ...)` |
| `modules/LivewireBasics/Models/GuestbookEntry.php` + `Database/...` | `livewire_basics_entries` table |
| `modules/LivewireBasics/Tests/Feature/LivewireBasicsTest.php` | Both forms reject the same inputs (shared dataset) |

## 4. How to implement it in a normal (non-modular) Laravel project

```bash
php artisan make:livewire Counter --class      # app/Livewire/Counter.php + resources/views/livewire/counter.blade.php
```

```php
class Counter extends Component
{
    public int $count = 0;
    public function increment(): void { $this->count++; }
    public function render() { return view('livewire.counter'); }
}
```

```blade
<div>
    {{ $count }} <button wire:click="increment">+</button>
</div>
```

Use it in any Blade view with `<livewire:counter />`. For a form: public properties bound with `wire:model`, a `rules()` method (or `#[Validate]` on each property) and `wire:submit="save"` calling `$this->validate()`. Livewire 4 also offers single-file components (`php artisan make:livewire counter`, PHP and Blade in one file). This project uses class components to match the starter kit.

## 5. Artisan commands

```bash
php artisan make:livewire Counter --class
php artisan make:livewire livewire-basics::counter --class   # inside this module (fix render() afterwards)
php artisan livewire:convert counter                          # switch between single-file / class formats
php artisan test modules/LivewireBasics
```

## 6. Common mistakes and gotchas

- **Public properties are user input.** The browser sends them back on every request and a user can edit them. Use `#[Locked]` for values the user must not change, and authorize in actions.
- **One root element** per component view, or Livewire can't track it.
- **Collections/models in public properties** are serialized to the browser on every request. Use `#[Computed]` for lists.
- **`wire:model` is deferred by default** in Livewire 3+: nothing is sent until an action runs. Use `.live` (every change, with `.debounce`) or `.blur` for instant validation.
- **`reset('count')`** restores the declared default (`0`), not the value set in `mount()`.
- **Missing `wire:key` in loops** causes wrong elements to update when the list changes.
- **Module components:** `make:livewire` writes a broken view name into `render()` for components outside `resources/views`. Change it to `view('livewire-basics::livewire.name')`.

## 7. Official docs

- Livewire: https://livewire.laravel.com/docs
- Properties: https://livewire.laravel.com/docs/properties
- Actions: https://livewire.laravel.com/docs/actions
- Validation: https://livewire.laravel.com/docs/validation
- Events: https://livewire.laravel.com/docs/events
