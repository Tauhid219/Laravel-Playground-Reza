<?php

namespace Modules\HelloModule\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\HelloModule\Models\Greeting;

/**
 * Concept: the Hello Module demo page — a module controller reading its own
 * model, its own config and rendering its own namespaced view.
 */
class HelloModuleController extends Controller
{
    public function __invoke(): View
    {
        // 📘 CONCEPT: Module config — 'hello-module.greetings_shown' comes from
        // modules/HelloModule/Config/hello-module.php via mergeConfigFrom().
        $greetings = Greeting::query()
            ->latest()
            ->limit(config('hello-module.greetings_shown'))
            ->get();

        // 📘 CONCEPT: Namespaced view — 'hello-module::index' means "index.blade.php in the
        // folder registered for hello-module" (see loadViewsFrom in the module provider).
        return view('hello-module::index', ['greetings' => $greetings]);
    }
}
