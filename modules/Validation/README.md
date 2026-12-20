# Validation

> Module `Validation` · slug `validation` · live demo: `/demo/validation`

## 1. What it is

Validation checks incoming data before your code uses it. This module validates an event registration form with a **Form Request**: built-in rules (`required`, `email`, `unique`, `between`, `in`, `date`/`after`, `confirmed`, `accepted`, `Password`), **conditional** (`required_if`) and **array** rules (`topics.*`, `distinct`), a **custom rule class**, a **closure rule**, `prepareForValidation()`, cross-field checks in `after()`, custom messages and attribute names, and three ways of **displaying errors**.

## 2. When to use it in real projects

On every request that accepts user input. Put rules in a Form Request when the controller would otherwise start with a long `validate([...])` call, when rules are reused, or when you need `prepareForValidation`/`after`. Write a rule class for checks you repeat across forms (phone numbers, national IDs, postcodes).

## 3. Files involved

| File | Role |
|---|---|
| `modules/Validation/Http/Requests/RegisterForEventRequest.php` | All rules, `prepareForValidation`, `after`, `messages`, `attributes` |
| `modules/Validation/Rules/BangladeshiMobileNumber.php` | Custom `ValidationRule` |
| `modules/Validation/Http/Controllers/EventRegistrationController.php` | Uses `validated()`, flashes the result |
| `modules/Validation/Resources/views/index.blade.php` | Error summary, per-field errors, `@error`, `old()` |
| `modules/Validation/Tests/Feature/ValidationTest.php` | A dataset of invalid inputs, each failing on the right field |

## 4. How to implement it in a normal (non-modular) Laravel project

```bash
php artisan make:request RegisterForEventRequest     # app/Http/Requests
php artisan make:rule BangladeshiMobileNumber        # app/Rules
```

```php
public function store(RegisterForEventRequest $request)
{
    Registration::create($request->validated());     // only runs when valid
    return redirect()->route('events.index')->with('status', 'Registered!');
}
```

For a quick one-off without a Form Request: `$validated = $request->validate(['name' => 'required|max:80']);`.
In the view: `$errors->any()`, `$errors->all()`, `@error('field') {{ $message }} @enderror`, and `old('field')` to refill inputs.

## 5. Artisan commands

```bash
php artisan make:request RegisterForEventRequest
php artisan make:rule BangladeshiMobileNumber
php artisan lang:publish        # copy lang/en/validation.php to change default messages app-wide
php artisan test modules/Validation
```

## 6. Common mistakes and gotchas

- **`$request->all()` instead of `validated()`** passes unvalidated fields straight into `create()`.
- **`nullable` vs `sometimes`:** `nullable` allows an empty value; `sometimes` skips the rules when the field is absent from the request.
- **Array rules need both levels:** `'topics' => 'array'` *and* `'topics.*' => '...'`. Errors are stored as `topics.0`, `topics.1`, so display `topics.*`.
- **`unique` on update forms** needs `Rule::unique('users')->ignore($user->id)`, or the record fails against itself.
- **`after:today` uses the server timezone** (`config('app.timezone')`).
- **Browser validation hides server validation** while testing. The demo form uses `novalidate` so you see Laravel's messages.
- **Run cross-field checks only when the fields are valid** (see `after()`), or one mistake produces two errors.
- **Never flash passwords** back to the session or log them. `Arr::except($validated, ['password'])`.
- **Windows gotcha:** `__('Validation')` returns the whole `validation.php` translation array, not the word "Validation", because the Windows filesystem finds `validation.php` for the key "Validation" regardless of case. On Linux it returns the string. Don't translate a single word that matches a lang file name.

## 7. Official docs

- Validation: https://laravel.com/docs/13.x/validation
- Form Requests: https://laravel.com/docs/13.x/validation#form-request-validation
- Available rules: https://laravel.com/docs/13.x/validation#available-validation-rules
- Custom rules: https://laravel.com/docs/13.x/validation#custom-validation-rules
