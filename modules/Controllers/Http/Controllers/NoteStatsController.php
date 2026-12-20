<?php

namespace Modules\Controllers\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Controllers\Services\NoteStatistics;

/**
 * Concept: an invokable (single action) controller with constructor injection.
 *
 * Created with `php artisan make:controller NoteStatsController --invokable`.
 */
class NoteStatsController extends Controller
{
    // 📘 CONCEPT: Constructor injection + autowiring — NoteStatistics is a plain class with no
    // binding anywhere. The container sees the type hint and builds it (and its own
    // dependencies) automatically. You only need a binding for interfaces or custom setup.
    public function __construct(private readonly NoteStatistics $statistics) {}

    public function __invoke(): View
    {
        return view('controllers::notes.stats', [
            'stats' => $this->statistics->summary(),
        ]);
    }
}
