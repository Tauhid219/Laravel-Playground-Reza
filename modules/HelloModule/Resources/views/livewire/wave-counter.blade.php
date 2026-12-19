<div class="flex items-center gap-4">
    <flux:button wire:click="wave" icon="hand-raised">{{ __('hello-module::messages.wave') }}</flux:button>

    <flux:text>{{ trans_choice('hello-module::messages.waves', $waves, ['count' => $waves]) }}</flux:text>
</div>
