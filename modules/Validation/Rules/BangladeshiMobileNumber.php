<?php

namespace Modules\Validation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Concept: a custom validation rule class.
 *
 * Accepts Bangladeshi mobile numbers: 01 + operator digit 3–9 + 8 digits,
 * optionally starting with +88 or 88 (e.g. 01712345678, +8801712345678).
 *
 * In a normal app: `php artisan make:rule BangladeshiMobileNumber` (app/Rules).
 * Use it in rules as an object: ['phone' => ['required', new BangladeshiMobileNumber]].
 */
class BangladeshiMobileNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // 📘 CONCEPT: $fail() marks the field invalid. :attribute is replaced with the field's
        // display name (from attributes() in the Form Request, or the field name).
        if (! is_string($value) || preg_match('/^(?:\+?88)?01[3-9]\d{8}$/', $value) !== 1) {
            $fail('The :attribute must be a Bangladeshi mobile number, like 01712345678.');
        }
    }
}
