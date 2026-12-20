<x-demo-page :title="__('Notes')" :description="__('NoteController@index: GET /demo/controllers/notes')">
    @session('status')
        <flux:callout variant="success" icon="check-circle"><flux:callout.text>{{ $value }}</flux:callout.text></flux:callout>
    @endsession

    <div class="flex gap-2">
        <flux:button variant="primary" icon="plus" :href="route('demo.controllers.notes.create')" wire:navigate>{{ __('New note') }}</flux:button>
        <flux:button icon="chart-bar" :href="route('demo.controllers.notes.stats')" wire:navigate>{{ __('Stats') }}</flux:button>
    </div>

    @forelse ($notes as $note)
        <flux:card class="flex items-start justify-between gap-4">
            <div>
                <flux:heading>
                    <flux:link :href="route('demo.controllers.notes.show', $note)" wire:navigate>{{ $note->title }}</flux:link>
                </flux:heading>
                <flux:text class="mt-1 line-clamp-2">{{ $note->body }}</flux:text>
            </div>
            <flux:button size="sm" :href="route('demo.controllers.notes.edit', $note)" wire:navigate>{{ __('Edit') }}</flux:button>
        </flux:card>
    @empty
        <flux:text>{{ __('No notes yet.') }}</flux:text>
    @endforelse
</x-demo-page>
