{{-- Rendered by the module's Route::fallback() with a 404 status. --}}
<x-demo-page :title="__('No route matched')" :description="__('Route::fallback() caught /:path', ['path' => $path])">
    <flux:callout variant="warning" icon="map">
        <flux:callout.text>
            {{ __('No route under /demo/routing matched this URL, or a parameter failed its where() constraint. The module\'s fallback route answered with a 404 instead of Laravel\'s default error page.') }}
        </flux:callout.text>
    </flux:callout>

    <div>
        <flux:button :href="route('demo.routing.index')" icon="arrow-left" wire:navigate>{{ __('All routing demos') }}</flux:button>
    </div>
</x-demo-page>
