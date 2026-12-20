<?php

namespace Modules\LivewireBasics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\LivewireBasics\Http\Requests\StoreGuestbookEntryRequest;
use Modules\LivewireBasics\Models\GuestbookEntry;

/**
 * Concept: the CLASSIC way to handle a form — compare with Livewire\GuestbookForm.
 *
 * Request cycle: browser POSTs the whole form → Form Request validates →
 * on failure Laravel redirects back with errors + old input → on success we
 * redirect (Post/Redirect/Get) and the browser loads the full page again.
 */
class GuestbookController extends Controller
{
    public function index(): View
    {
        return view('livewire-basics::index');
    }

    public function store(StoreGuestbookEntryRequest $request): RedirectResponse
    {
        GuestbookEntry::query()->create([
            ...$request->validated(),
            'source' => 'classic',
        ]);

        // 📘 CONCEPT: Fragment redirect — withFragment() jumps back to the form's anchor after
        // the full page reload, so the user doesn't land at the top of the page.
        return redirect()
            ->route('demo.livewire-basics.index')
            ->withFragment('classic-form')
            ->with('status', 'Saved by the classic controller form.');
    }
}
