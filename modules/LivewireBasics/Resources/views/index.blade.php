{{--
    Livewire Basics demo page, rendered by GuestbookController::index() (a normal controller).
    Livewire components are embedded with <livewire:...> tags, like Blade components.
--}}
<x-demo-page :title="__('Livewire Basics')" :description="config('modules.modules.livewire-basics.description')">
    <flux:card class="flex flex-col gap-3">
        <flux:heading size="lg">{{ __('Properties and actions') }}</flux:heading>
        <flux:text class="text-sm">{{ __('Counter: public properties, mount() arguments, a #[Locked] property, actions with parameters and a #[Computed] value.') }}</flux:text>

        <livewire:livewire-basics::counter :start="5" :step="1" />
    </flux:card>

    <div class="grid gap-4 lg:grid-cols-2">
        <flux:card id="classic-form" class="flex flex-col gap-4">
            <div>
                <flux:heading size="lg">{{ __('Classic controller form') }}</flux:heading>
                <flux:text class="text-sm">{{ __('POST → Form Request → redirect back with errors, or redirect with a flash message. Full page reload either way.') }}</flux:text>
            </div>

            @session('status')
                <flux:callout variant="success" icon="check-circle"><flux:callout.text>{{ $value }}</flux:callout.text></flux:callout>
            @endsession

            <form method="POST" action="{{ route('demo.livewire-basics.entries.store') }}#classic-form" class="flex flex-col gap-4">
                @csrf
                <flux:input name="name" :label="__('Name')" :value="old('name')" />
                <flux:textarea name="message" :label="__('Message')" rows="3">{{ old('message') }}</flux:textarea>
                <div>
                    <flux:button type="submit" variant="primary">{{ __('Save with the controller') }}</flux:button>
                </div>
            </form>
        </flux:card>

        <flux:card class="flex flex-col gap-4">
            <div>
                <flux:heading size="lg">{{ __('Livewire form') }}</flux:heading>
                <flux:text class="text-sm">{{ __('Same rules. Validates on blur and while typing, saves over AJAX, no reload.') }}</flux:text>
            </div>

            <livewire:livewire-basics::guestbook-form />
        </flux:card>
    </div>

    <flux:card class="flex flex-col gap-3">
        <flux:heading size="lg">{{ __('Latest entries') }}</flux:heading>
        <flux:text class="text-sm">{{ __('A separate component. It refreshes when the Livewire form dispatches "entry-added"; the classic form reloads the whole page anyway.') }}</flux:text>

        <livewire:livewire-basics::entry-list />
    </flux:card>
</x-demo-page>
