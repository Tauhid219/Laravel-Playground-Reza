{{-- The same information as `php artisan route:list --name=demo.controllers`, rendered by PageController::routes(). --}}
<x-demo-page :title="__('Controllers: route list')" :description="__('Every route registered by this module. Notice the 7 notes.* routes created by a single Route::resource() line.')">
    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Method') }}</flux:table.column>
            <flux:table.column>{{ __('URI') }}</flux:table.column>
            <flux:table.column>{{ __('Name') }}</flux:table.column>
            <flux:table.column>{{ __('Action') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($routes as $route)
                <flux:table.row>
                    <flux:table.cell class="font-mono text-xs">{{ $route['methods'] }}</flux:table.cell>
                    <flux:table.cell class="font-mono text-xs">{{ $route['uri'] }}</flux:table.cell>
                    <flux:table.cell class="font-mono text-xs">{{ $route['name'] }}</flux:table.cell>
                    <flux:table.cell class="font-mono text-xs">{{ $route['action'] }}</flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</x-demo-page>
