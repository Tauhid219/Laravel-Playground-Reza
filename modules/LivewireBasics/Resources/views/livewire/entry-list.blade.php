<div>
    <ul class="flex flex-col gap-2">
        {{-- wire:key helps Livewire match list items between renders (like React's key). --}}
        @forelse ($this->entries as $entry)
            <li wire:key="entry-{{ $entry->id }}" class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                <div class="flex items-center gap-2">
                    <span class="font-medium">{{ $entry->name }}</span>
                    <flux:badge size="sm" :color="$entry->source === 'livewire' ? 'violet' : 'zinc'">{{ $entry->source }}</flux:badge>
                </div>
                <flux:text class="text-sm">{{ $entry->message }}</flux:text>
            </li>
        @empty
            <li><flux:text>{{ __('No entries yet.') }}</flux:text></li>
        @endforelse
    </ul>
</div>
