<x-demo-page :title="__('Controllers')" :description="config('modules.modules.controllers.description')">
    <div class="grid gap-4 md:grid-cols-3">
        <flux:card class="flex flex-col gap-3">
            <flux:heading size="lg">{{ __('Resource controller') }}</flux:heading>
            <flux:text>{{ __('NoteController: index, create, store, show, edit, update, destroy, all from one Route::resource() line.') }}</flux:text>
            <div class="mt-auto">
                <flux:button size="sm" variant="primary" :href="route('demo.controllers.notes.index')" wire:navigate>{{ __('Open notes') }}</flux:button>
            </div>
        </flux:card>

        <flux:card class="flex flex-col gap-3">
            <flux:heading size="lg">{{ __('Invokable controller') }}</flux:heading>
            <flux:text>{{ __('NoteStatsController: one __invoke() action, with a service injected through the constructor.') }}</flux:text>
            <div class="mt-auto">
                <flux:button size="sm" :href="route('demo.controllers.notes.stats')" wire:navigate>{{ __('Open stats') }}</flux:button>
            </div>
        </flux:card>

        <flux:card class="flex flex-col gap-3">
            <flux:heading size="lg">{{ __('Plain controller') }}</flux:heading>
            <flux:text>{{ __('PageController: two actions grouped with Route::controller(). It also renders this module\'s route list.') }}</flux:text>
            <div class="mt-auto">
                <flux:button size="sm" :href="route('demo.controllers.routes')" wire:navigate>{{ __('Show the route list') }}</flux:button>
            </div>
        </flux:card>
    </div>
</x-demo-page>
