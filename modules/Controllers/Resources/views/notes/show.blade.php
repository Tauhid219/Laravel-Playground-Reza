<x-demo-page :title="$note->title" :description="__('NoteController@show: GET /demo/controllers/notes/:id', ['id' => $note->id])">
    @session('status')
        <flux:callout variant="success" icon="check-circle"><flux:callout.text>{{ $value }}</flux:callout.text></flux:callout>
    @endsession

    <flux:text class="whitespace-pre-line">{{ $note->body }}</flux:text>

    <div class="flex gap-2">
        <flux:button :href="route('demo.controllers.notes.edit', $note)" wire:navigate>{{ __('Edit') }}</flux:button>

        <form method="POST" action="{{ route('demo.controllers.notes.destroy', $note) }}">
            @csrf
            @method('DELETE')
            <flux:button type="submit" variant="danger">{{ __('Delete') }}</flux:button>
        </form>

        <flux:button :href="route('demo.controllers.notes.index')" wire:navigate>{{ __('All notes') }}</flux:button>
    </div>
</x-demo-page>
