<?php

namespace Modules\LivewireBasics\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Concept: one set of validation rules, used by two different forms.
 *
 * GuestbookController::store() gets these rules by type-hinting this class.
 * The Livewire GuestbookForm component calls static::entryRules() directly,
 * so both forms always accept and reject exactly the same input.
 */
class StoreGuestbookEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return self::entryRules();
    }

    /**
     * The shared rules. Static, so Livewire can use them without building a request.
     *
     * @return array<string, list<string>>
     */
    public static function entryRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'message' => ['required', 'string', 'min:5', 'max:'.self::MESSAGE_MAX_LENGTH],
        ];
    }

    public const MESSAGE_MAX_LENGTH = 280;
}
