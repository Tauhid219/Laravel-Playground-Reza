{{--
    Shared page shell for every module demo: layout, heading, a link back to the
    dashboard. It lives in the shared core (resources/views/components), so any
    module can use it as <x-demo-page> without depending on another module.
--}}
@props([
    'title',
    'description' => null,
])

<x-layouts::app :title="$title">
    <div class="flex w-full flex-1 flex-col gap-6">
        <div class="flex flex-col gap-2">
            <flux:link :href="route('dashboard')" variant="subtle" class="text-sm" wire:navigate>
                &larr; {{ __('Back to dashboard') }}
            </flux:link>

            <flux:heading size="xl" level="1">{{ $title }}</flux:heading>

            @if ($description)
                <flux:text>{{ $description }}</flux:text>
            @endif
        </div>

        <flux:separator />

        {{ $slot }}
    </div>
</x-layouts::app>
