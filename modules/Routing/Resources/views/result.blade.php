{{-- Shows what the router matched for the current request. --}}
<x-demo-page :title="__('Routing')" :description="$concept">
    <flux:card class="flex flex-col gap-4">
        <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-[max-content_1fr]">
            <dt class="font-medium text-zinc-500">{{ __('Route name') }}</dt>
            <dd class="font-mono" data-test="route-name">{{ $routeName ?? '(unnamed)' }}</dd>

            <dt class="font-medium text-zinc-500">{{ __('URI pattern') }}</dt>
            <dd class="font-mono">{{ $uriPattern }}</dd>

            <dt class="font-medium text-zinc-500">{{ __('Requested URL') }}</dt>
            <dd class="break-all font-mono">{{ $url }}</dd>

            @foreach ($values as $key => $value)
                <dt class="font-medium text-zinc-500">{{ $key }}</dt>
                <dd class="font-mono">{{ $value }}</dd>
            @endforeach
        </dl>
    </flux:card>

    <div>
        <flux:button :href="route('demo.routing.index')" icon="arrow-left" wire:navigate>{{ __('All routing demos') }}</flux:button>
    </div>
</x-demo-page>
