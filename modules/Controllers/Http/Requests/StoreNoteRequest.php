<?php

namespace Modules\Controllers\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation for NoteController::store(). The Validation module covers
 * Form Requests in depth; this one is deliberately simple.
 */
class StoreNoteRequest extends FormRequest
{
    /**
     * Anyone who reached the route (auth middleware) may create notes.
     * Authorization with policies comes in Phase 4.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
        ];
    }
}
