{{-- Served directly by Route::view('about', 'routing::about', ['source' => ...]): no controller. --}}
<x-demo-page :title="__('Routing')" :description="__('A page served by :source', ['source' => $source])">
    <flux:text>
        {{ __('Route::view() is handy for static pages: the route maps straight to a view, and the optional third argument passes data to it.') }}
    </flux:text>

    <div>
        <flux:button :href="route('demo.routing.index')" icon="arrow-left" wire:navigate>{{ __('All routing demos') }}</flux:button>
    </div>
</x-demo-page>
