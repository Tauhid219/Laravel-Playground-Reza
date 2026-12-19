{{--
    Hello Module demo page. Every piece of the module pipeline shows up here:
    route → controller → model (migration, factory, seeder) → namespaced view,
    plus a module Livewire component and module translations.
--}}
<x-demo-page :title="__('Hello Module')" :description="config('modules.modules.hello-module.description')">
    <flux:card class="flex flex-col gap-3">
        <flux:heading size="lg">{{ __('Livewire component from the module') }}</flux:heading>
        <flux:text>&lt;livewire:hello-module::wave-counter /&gt;</flux:text>

        <livewire:hello-module::wave-counter />
    </flux:card>

    <flux:card class="flex flex-col gap-3">
        <flux:heading size="lg">{{ __('hello-module::messages.greetings_heading') }}</flux:heading>
        <flux:text>{{ __('Rows from the hello_greetings table, created by the module migration and seeder.') }}</flux:text>

        @if ($greetings->isEmpty())
            <flux:callout icon="information-circle">
                <flux:callout.text>{{ __('hello-module::messages.no_greetings') }}</flux:callout.text>
            </flux:callout>
        @else
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('Message') }}</flux:table.column>
                    <flux:table.column>{{ __('Author') }}</flux:table.column>
                    <flux:table.column>{{ __('Created') }}</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($greetings as $greeting)
                        <flux:table.row :key="$greeting->id">
                            <flux:table.cell>{{ $greeting->message }}</flux:table.cell>
                            <flux:table.cell>{{ $greeting->author }}</flux:table.cell>
                            <flux:table.cell>{{ $greeting->created_at?->diffForHumans() }}</flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        @endif
    </flux:card>
</x-demo-page>
