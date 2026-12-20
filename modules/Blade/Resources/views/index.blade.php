{{--
    Blade demo index. This page uses a COMPONENT layout (<x-demo-page> wraps <x-layouts::app>),
    the modern style. The "classic layout" page shows the older @extends/@section style.
    Each section renders a live result, and shows its source from Resources/snippets/*.txt.
--}}
<x-demo-page :title="__('Blade')" :description="config('modules.modules.blade.description')">
    <div>
        <flux:button :href="route('demo.blade.classic')" icon="rectangle-group" wire:navigate>
            {{ __('Compare: the same kind of page with a classic @@extends layout') }}
        </flux:button>
    </div>

    <x-blade::section :heading="__('Components, props, slots and attributes')" :code="$snippets['components']">
        <x-blade::alert type="warning" class="mt-2" id="stock-alert">
            <x-slot:title>Low stock</x-slot:title>
            Only 3 mangoes left.
        </x-blade::alert>

        <div class="grid gap-3 sm:grid-cols-3">
            <x-blade::stat-card label="Orders today" :value="42" :change="12.5" />
            <x-blade::stat-card label="Refunds" :value="3" :change="-4" />
            <x-blade::stat-card label="" :value="0" />
        </div>
    </x-blade::section>

    <x-blade::section :heading="__('Echoing: escaped vs raw')" :code="$snippets['echo']">
        <div class="rounded border border-zinc-200 p-2 text-sm dark:border-zinc-700" data-test="escaped">{{ $untrustedHtml }}</div>
        {{-- Raw output of a <script> would run it; strip_tags keeps the demo harmless while still showing {!! !!} rendering HTML. --}}
        <div class="rounded border border-zinc-200 p-2 text-sm dark:border-zinc-700">{!! strip_tags($untrustedHtml, '<strong>') !!}</div>
        <div class="text-sm">@{{ this is printed literally }}</div>
    </x-blade::section>

    <x-blade::section :heading="__('Loops and the $loop variable')" :code="$snippets['loops']">
        <ul class="text-sm">
            @foreach ($fruits as $fruit)
                <li @class(['font-bold' => $loop->first, 'italic' => $loop->last])>
                    {{ $loop->iteration }}/{{ $loop->count }} {{ $fruit }}
                </li>
            @endforeach
        </ul>

        <ul class="text-sm">
            @forelse ($emptyList as $item)
                <li>{{ $item }}</li>
            @empty
                <li>Nothing here.</li>
            @endforelse
        </ul>
    </x-blade::section>

    <x-blade::section :heading="__('Conditionals')" :code="$snippets['conditionals']">
        <ul class="list-inside list-disc text-sm">
            <li>
                @switch($status)
                    @case('pending') Waiting @break
                    @case('shipped') On the way @break
                    @default Unknown
                @endswitch
            </li>
            <li>@auth Logged in as {{ auth()->user()->name }} @endauth</li>
            <li>@unless ($fruits === []) The list is not empty. @endunless</li>
            <li>@isset($price) Price is set. @endisset</li>
            <li>@empty($emptyList) $emptyList is empty. @endempty</li>
        </ul>
    </x-blade::section>

    <x-blade::section :heading="__('Form helpers: @@selected, @@checked, @@disabled')" :code="$snippets['forms']">
        <div class="flex flex-wrap items-center gap-3 text-sm">
            <select name="fruit" class="rounded border border-zinc-300 px-2 py-1 dark:border-zinc-600 dark:bg-zinc-800">
                @foreach ($fruits as $fruit)
                    <option value="{{ $fruit }}" @selected($fruit === $selectedFruit)>{{ $fruit }}</option>
                @endforeach
            </select>
            <label class="flex items-center gap-1"><input type="checkbox" @checked(true)> checked</label>
            <button type="button" class="rounded border px-2 py-1" @disabled($fruits === [])>Order</button>
        </div>
    </x-blade::section>

    <x-blade::section :heading="__('Custom directives')" :code="$snippets['custom']">
        <div class="text-sm" data-test="bdt">@bdt($price)</div>

        <div class="text-sm">
            @moduleEnabled('hello-module')
                Hello Module is on.
            @else
                Hello Module is off.
            @endmoduleEnabled
        </div>
    </x-blade::section>

    <x-blade::section :heading="__('Stacks and @@once')" :code="$snippets['stacks']">
        @foreach (range(1, 3) as $iteration)
            @once
                @push('demo-notes')
                    <li>Pushed once, even inside a loop.</li>
                @endpush
            @endonce
        @endforeach

        <ul class="list-inside list-disc text-sm">
            @stack('demo-notes')
        </ul>
    </x-blade::section>
</x-demo-page>
