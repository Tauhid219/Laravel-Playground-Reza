<?php

namespace Modules\Controllers\Http\Controllers;

use App\Http\Controllers\Controller;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Modules\Controllers\Http\Requests\StoreNoteRequest;
use Modules\Controllers\Http\Requests\UpdateNoteRequest;
use Modules\Controllers\Models\Note;
use Symfony\Component\HttpFoundation\Response;

/**
 * Concept: a resource controller — the 7 conventional CRUD actions for one model.
 *
 * Generated in a normal app with `php artisan make:controller NoteController --resource --model=Note --requests`.
 * The method names (index, create, store, show, edit, update, destroy) must match
 * exactly what Route::resource() expects.
 */
class NoteController extends Controller implements HasMiddleware
{
    /**
     * 📘 CONCEPT: Controller middleware (Laravel 11+) — implement HasMiddleware and return
     * Middleware objects. `only`/`except` limit them to some actions. Before Laravel 11 this
     * was $this->middleware() in the constructor, which no longer exists on the base Controller.
     *
     * @return array<int, Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function (Request $request, Closure $next): Response {
                $response = $next($request);
                $response->headers->set('X-Controller-Middleware', 'NoteController');

                return $response;
            }, only: ['index']),
        ];
    }

    public function index(): View
    {
        return view('controllers::notes.index', [
            'notes' => Note::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('controllers::notes.create');
    }

    // 📘 CONCEPT: Form Request injection — StoreNoteRequest validates BEFORE this method runs.
    // If validation fails, Laravel redirects back with errors; this code never executes.
    public function store(StoreNoteRequest $request): RedirectResponse
    {
        // 📘 CONCEPT: validated() — only the fields that have rules. Passing $request->all()
        // would let a user send extra columns (mass assignment).
        $note = Note::query()->create($request->validated());

        // 📘 CONCEPT: Post/Redirect/Get — redirect after a successful POST, so refreshing the
        // page doesn't submit the form again. with() flashes a message for one request only.
        return redirect()
            ->route('demo.controllers.notes.show', $note)
            ->with('status', 'Note created.');
    }

    // 📘 CONCEPT: Route model binding — {note} in the resource route becomes this Note.
    public function show(Note $note): View
    {
        return view('controllers::notes.show', ['note' => $note]);
    }

    public function edit(Note $note): View
    {
        return view('controllers::notes.edit', ['note' => $note]);
    }

    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        $note->update($request->validated());

        return redirect()
            ->route('demo.controllers.notes.show', $note)
            ->with('status', 'Note updated.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return redirect()
            ->route('demo.controllers.notes.index')
            ->with('status', 'Note deleted.');
    }
}
