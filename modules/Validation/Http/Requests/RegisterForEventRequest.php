<?php

namespace Modules\Validation\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;
use Modules\Validation\Rules\BangladeshiMobileNumber;

/**
 * Concept: a Form Request — validation (and authorization) in its own class.
 *
 * The controller type-hints this class; Laravel runs it BEFORE the controller
 * method. On failure it redirects back with $errors and old input (or returns
 * 422 JSON for API requests), so the controller only ever sees valid data.
 *
 * Order of execution: authorize() → prepareForValidation() → rules() →
 * after() callbacks → passedValidation().
 */
class RegisterForEventRequest extends FormRequest
{
    public const TICKET_TYPES = ['standard', 'student', 'vip'];

    /**
     * Returning false here gives a 403 before any validation runs.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 📘 CONCEPT: prepareForValidation — clean the input BEFORE the rules see it, so users
     * aren't rejected for harmless formatting (spaces in a phone number, capital letters
     * in an email). validated() returns these cleaned values.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace('/[\s\-()]/', '', (string) $this->input('phone')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }

    /**
     * @return array<string, ValidationRule|Closure|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],

            // 📘 CONCEPT: Rule::unique — checks the database. Here: an email no user has
            // registered with. On an update form add ->ignore($model->id) or the record's own
            // email would fail the check.
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],

            // 📘 CONCEPT: Custom rule object — reusable, testable, with its own message.
            'phone' => ['required', new BangladeshiMobileNumber],

            'age' => ['required', 'integer', 'between:16,120'],

            'ticket_type' => ['required', Rule::in(self::TICKET_TYPES)],

            // 📘 CONCEPT: Conditional rule — required only when ticket_type is "student";
            // otherwise it may be empty (nullable) and is not checked further.
            'student_id' => ['nullable', 'required_if:ticket_type,student', 'string', 'max:20'],

            'event_date' => ['required', 'date', 'after:today'],

            // 📘 CONCEPT: Array validation — the array itself, then every item with ".*".
            // distinct rejects duplicates; without "array" a string "a,b" would sneak through.
            'topics' => ['nullable', 'array', 'max:3'],
            'topics.*' => ['string', 'distinct', Rule::in(['livewire', 'eloquent', 'queues', 'testing'])],

            // 📘 CONCEPT: Closure rule — for a one-off check not worth its own class.
            'coupon' => ['nullable', 'string', function (string $attribute, mixed $value, Closure $fail): void {
                if ($value !== 'LARAVEL13') {
                    $fail('The :attribute is not valid. Try LARAVEL13.');
                }
            }],

            // 📘 CONCEPT: confirmed — needs a matching password_confirmation field.
            // Password::min(8)->letters()->numbers() is the fluent password rule object.
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],

            // 📘 CONCEPT: accepted — must be "yes", "on", 1 or true. A plain "required" fails for an
            // unchecked checkbox anyway, but accepted also rejects "0" or "no".
            'terms' => ['accepted'],
        ];
    }

    /**
     * 📘 CONCEPT: after() — checks that need several fields at once or need ALL rules to have
     * passed first. Return callables; each receives the Validator.
     *
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                // Only run when age and ticket_type themselves are valid; otherwise the user
                // would see two errors for one mistake.
                if ($validator->errors()->hasAny(['age', 'ticket_type'])) {
                    return;
                }

                if ($this->input('ticket_type') === 'vip' && (int) $this->input('age') < 21) {
                    $validator->errors()->add('ticket_type', 'VIP tickets are only for guests aged 21 or over.');
                }
            },
        ];
    }

    /**
     * Custom messages for specific field.rule pairs.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required_if' => 'Please enter your student ID for a student ticket.',
            'event_date.after' => 'The event date must be in the future.',
            'terms.accepted' => 'You must accept the terms to register.',
        ];
    }

    /**
     * Human-friendly names used for :attribute in every message.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'phone' => 'mobile number',
            'ticket_type' => 'ticket type',
            'event_date' => 'event date',
            'topics.*' => 'topic',
        ];
    }
}
