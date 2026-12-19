<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ModuleRegistry;
use Illuminate\View\View;

/**
 * Concept: an invokable (single action) controller that renders the feature dashboard.
 */
class DashboardController extends Controller
{
    // 📘 CONCEPT: Method injection — Laravel resolves ModuleRegistry from the container
    // (bound as a singleton in App\Providers\ModuleServiceProvider). Core depends on the
    // shared registry in app/, never on another module's classes.
    public function __invoke(ModuleRegistry $modules): View
    {
        return view('core::dashboard', [
            'modules' => $modules->demos(),
        ]);
    }
}
