<?php

namespace Modules\Routing\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Modules\Routing\Models\Article;

/**
 * Concept: what a controller receives from the router.
 *
 * Every action renders the same "result" view, which prints the matched
 * route's name, URI pattern and parameters, so you can see exactly what
 * the router did with the URL you clicked.
 */
class RouteDemoController extends Controller
{
    public function index(): View
    {
        return view('routing::index', [
            'publishedArticle' => Article::query()->published()->orderBy('id')->first(),
            'draftArticle' => Article::query()->whereNull('published_at')->orderBy('id')->first(),
        ]);
    }

    // 📘 CONCEPT: Route parameters arrive as controller arguments, matched by NAME ({id} → $id),
    // not by position. Type hints (int) are cast from the URL string for you.
    public function number(Request $request, int $id): View
    {
        return $this->result($request, 'Required parameter with whereNumber()', ['id' => $id]);
    }

    public function greet(Request $request, string $name = 'guest'): View
    {
        return $this->result($request, 'Optional parameter with a default value', [
            'name' => $name,
            'greeting' => "Hello, {$name}!",
        ]);
    }

    public function category(Request $request, string $category): View
    {
        return $this->result($request, 'Parameter limited with whereIn()', ['category' => $category]);
    }

    public function order(Request $request, string $code): View
    {
        return $this->result($request, 'Parameter limited with a regex where()', ['code' => $code]);
    }

    // 📘 CONCEPT: Implicit binding — the router already loaded the model; no Article::find() here.
    // Both articles.show ({article}, by id) and articles.by-slug ({article:slug}) use this action.
    public function article(Request $request, Article $article): View
    {
        return $this->result($request, 'Implicit route model binding', [
            'article' => "#{$article->id} {$article->title}",
            'looked up by' => $request->route()?->bindingFieldFor('article') ?? 'id (primary key)',
        ]);
    }

    public function published(Request $request, Article $publishedArticle): View
    {
        return $this->result($request, 'Explicit binding with Route::bind()', [
            'article' => "#{$publishedArticle->id} {$publishedArticle->title}",
            'published at' => (string) $publishedArticle->published_at,
        ]);
    }

    public function adminReports(Request $request): View
    {
        return $this->result($request, 'Route inside a nested group', []);
    }

    public function fallback(Request $request): Response
    {
        // 📘 CONCEPT: A fallback route returns 200 unless you set the status yourself.
        // Return 404 so browsers, crawlers and tests know the page doesn't exist.
        return response()->view('routing::fallback', ['path' => $request->path()], 404);
    }

    /**
     * Render the shared result page for a demo route.
     *
     * @param  array<string, scalar>  $values
     */
    private function result(Request $request, string $concept, array $values): View
    {
        $route = $request->route();

        return view('routing::result', [
            'concept' => $concept,
            'values' => $values,
            'routeName' => $route?->getName(),
            'uriPattern' => $route?->uri(),
            'url' => $request->fullUrl(),
        ]);
    }
}
