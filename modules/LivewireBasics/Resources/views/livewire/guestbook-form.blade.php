<div>
    {{-- 📘 CONCEPT: wire:submit — calls save() and prevents the browser's normal form POST.
         No @csrf needed: Livewire protects its own requests. --}}
    <form wire:submit="save" class="flex flex-col gap-4">
        {{-- .blur: sync (and validate) when the field loses focus, not on every key press. --}}
        <flux:input wire:model.blur="name" :label="__('Name')" />

        {{-- .live.debounce: sync while typing, at most every 300 ms. Needed for the live counter. --}}
        <flux:textarea wire:model.live.debounce.300ms="message" :label="__('Message')" rows="3" />

        <flux:text class="text-xs">{{ mb_strlen($message) }} / {{ $maxLength }}</flux:text>

        <div class="flex items-center gap-3">
            <flux:button type="submit" variant="primary">{{ __('Save with Livewire') }}</flux:button>
            {{-- 📘 CONCEPT: wire:loading — shown only while the save() request is in flight. --}}
            <flux:text wire:loading wire:target="save" class="text-sm">{{ __('Saving…') }}</flux:text>
        </div>

        @if ($savedMessage)
            <flux:callout variant="success" icon="check-circle"><flux:callout.text>{{ $savedMessage }}</flux:callout.text></flux:callout>
        @endif
    </form>
</div>
