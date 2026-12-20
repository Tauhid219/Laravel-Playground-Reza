{{-- 📘 CONCEPT: A Livewire view must have exactly ONE root element. --}}
<div class="flex flex-col gap-3">
    <div class="flex items-baseline gap-3">
        <flux:heading size="xl" data-test="count">{{ $count }}</flux:heading>
        <flux:badge size="sm">{{ $this->parity }}</flux:badge>
        <flux:text class="text-sm">{{ __('step :step (locked)', ['step' => $step]) }}</flux:text>
    </div>

    <div class="flex flex-wrap gap-2">
        <flux:button size="sm" wire:click="decrement" icon="minus" :aria-label="__('Decrement')" />
        <flux:button size="sm" wire:click="increment" icon="plus" :aria-label="__('Increment')" />
        <flux:button size="sm" wire:click="add(10)">+10</flux:button>
        <flux:button size="sm" variant="ghost" wire:click="resetCount">{{ __('Reset') }}</flux:button>
    </div>
</div>
