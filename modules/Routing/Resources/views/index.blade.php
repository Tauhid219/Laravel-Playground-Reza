{{--
    Routing demo index: every link is built with route() from a route NAME,
    never a hard-coded URL. Change a URI in Routes/web.php and these links follow.
--}}
@php
    /**
     * Demo links grouped by concept: [label, url, expected result].
     * route() with a missing model would throw, so links needing seeded data are only added when it exists.
     */
    $groups = [
        'Named routes, Route::view and Route::redirect' => [
            ['route(\'demo.routing.about\')', route('demo.routing.about'), 'A page served by Route::view()'],
            ['route(\'demo.routing.old-home\')', route('demo.routing.old-home'), '301 redirect back to this page'],
        ],
        'Parameters and constraints' => [
            ['route(\'demo.routing.numbers\', 42)', route('demo.routing.numbers', 42), 'Matches whereNumber()'],
            ['/demo/routing/numbers/abc', url('demo/routing/numbers/abc'), 'No match: falls through to the fallback (404)'],
            ['route(\'demo.routing.greet\')', route('demo.routing.greet'), 'Optional parameter left out: default "guest"'],
            ['route(\'demo.routing.greet\', \'Reza\')', route('demo.routing.greet', 'Reza'), 'Optional parameter given'],
            ['route(\'demo.routing.categories\', \'tips\')', route('demo.routing.categories', 'tips'), 'Allowed by whereIn()'],
            ['/demo/routing/categories/cooking', url('demo/routing/categories/cooking'), 'Not in the whereIn() list: 404'],
            ['route(\'demo.routing.orders\', \'ABC-123\')', route('demo.routing.orders', 'ABC-123'), 'Matches the regex'],
        ],
        'Route model binding' => array_filter([
            $publishedArticle ? ['route(\'demo.routing.articles.show\', $article)', route('demo.routing.articles.show', $publishedArticle), 'Implicit binding by id'] : null,
            ['/demo/routing/articles/999999', url('demo/routing/articles/999999'), 'Unknown id: missing() redirects back here'],
            $publishedArticle ? ['route(\'demo.routing.articles.by-slug\', $article)', route('demo.routing.articles.by-slug', $publishedArticle), 'Custom key {article:slug}'] : null,
            $publishedArticle ? ['route(\'demo.routing.published\', $article->slug)', route('demo.routing.published', $publishedArticle->slug), 'Explicit binding: published article'] : null,
            $draftArticle ? ['route(\'demo.routing.published\', $draft->slug)', route('demo.routing.published', $draftArticle->slug), 'Explicit binding: draft, so 404'] : null,
        ]),
        'Groups and fallback' => [
            ['route(\'demo.routing.admin.reports\')', route('demo.routing.admin.reports'), 'Nested prefix + name group'],
            ['/demo/routing/does-not-exist', url('demo/routing/does-not-exist'), 'The module\'s fallback route (404)'],
        ],
    ];
@endphp

<x-demo-page :title="__('Routing')" :description="config('modules.modules.routing.description')">
    @session('status')
        <flux:callout variant="warning" icon="exclamation-triangle">
            <flux:callout.text>{{ $value }}</flux:callout.text>
        </flux:callout>
    @endsession

    @unless ($publishedArticle)
        <flux:callout icon="information-circle">
            <flux:callout.text>{{ __('No articles yet, so the binding links are hidden. Run php artisan db:seed.') }}</flux:callout.text>
        </flux:callout>
    @endunless

    @foreach ($groups as $heading => $links)
        <flux:card class="flex flex-col gap-3">
            <flux:heading size="lg">{{ $heading }}</flux:heading>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Link built with') }}</flux:table.column>
                    <flux:table.column>{{ __('Expected result') }}</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($links as [$label, $url, $expected])
                        <flux:table.row>
                            <flux:table.cell>
                                <flux:link :href="$url" class="font-mono text-sm">{{ $label }}</flux:link>
                            </flux:table.cell>
                            <flux:table.cell>{{ $expected }}</flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </flux:card>
    @endforeach
</x-demo-page>
