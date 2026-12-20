<x-demo-page :title="__('Note stats')" :description="__('NoteStatsController::__invoke(), with NoteStatistics injected through the constructor.')">
    <div class="grid gap-4 sm:grid-cols-3">
        <flux:card>
            <flux:text>{{ __('Total notes') }}</flux:text>
            <flux:heading size="xl" data-test="total-notes">{{ $stats['total'] }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text>{{ __('Longest title') }}</flux:text>
            <flux:heading>{{ $stats['longest_title'] ?? '—' }}</flux:heading>
        </flux:card>
        <flux:card>
            <flux:text>{{ __('Latest note') }}</flux:text>
            <flux:heading>{{ $stats['latest_at'] ?? '—' }}</flux:heading>
        </flux:card>
    </div>

    <div>
        <flux:button :href="route('demo.controllers.notes.index')" icon="arrow-left" wire:navigate>{{ __('All notes') }}</flux:button>
    </div>
</x-demo-page>
