<?php

namespace Modules\Validation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;
use Modules\Validation\Http\Requests\RegisterForEventRequest;

/**
 * Concept: a controller that relies entirely on a Form Request for validation.
 * Nothing is stored: the demo only shows what validated() returns.
 */
class EventRegistrationController extends Controller
{
    public function create(): View
    {
        return view('validation::index', [
            'ticketTypes' => RegisterForEventRequest::TICKET_TYPES,
        ]);
    }

    public function store(RegisterForEventRequest $request): RedirectResponse
    {
        // 📘 CONCEPT: validated() — only the fields that have rules, after prepareForValidation().
        // Never flash or log passwords: they're removed before the data is shown back.
        $validated = Arr::except($request->validated(), ['password']);

        return redirect()
            ->route('demo.validation.index')
            ->with('validated', $validated);
    }
}
