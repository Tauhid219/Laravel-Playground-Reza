<?php

namespace Modules\Controllers\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\View\View;

/**
 * Concept: a plain controller with several actions, routed with Route::controller().
 */
class PageController extends Controller
{
    public function index(): View
    {
        return view('controllers::index');
    }

    // 📘 CONCEPT: Method injection — the container also resolves type-hinted arguments of
    // controller methods, next to route parameters. Here: the Router itself.
    public function routes(Router $router): View
    {
        $routes = collect($router->getRoutes()->getRoutes())
            ->filter(fn (Route $route): bool => str_starts_with((string) $route->getName(), 'demo.controllers.'))
            ->map(fn (Route $route): array => [
                'methods' => implode('|', array_diff($route->methods(), ['HEAD'])),
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'action' => class_basename($route->getActionName()),
            ])
            ->values();

        return view('controllers::routes', ['routes' => $routes]);
    }
}
