{{--
    Anonymous component: <x-blade::alert type="warning"><x-slot:title>...</x-slot:title>Body</x-blade::alert>

    📘 CONCEPT: @props — declares which attributes are props (with defaults). Everything else
    lands in $attributes and can be merged onto the root element.
--}}
@props([
    'type' => 'info',
])

@php
    $colors = [
        'info' => 'border-sky-300 bg-sky-50 text-sky-900 dark:border-sky-700 dark:bg-sky-950 dark:text-sky-100',
        'success' => 'border-green-300 bg-green-50 text-green-900 dark:border-green-700 dark:bg-green-950 dark:text-green-100',
        'warning' => 'border-amber-300 bg-amber-50 text-amber-900 dark:border-amber-700 dark:bg-amber-950 dark:text-amber-100',
    ];
@endphp

{{-- 📘 CONCEPT: $attributes->merge — caller's class="..." is APPENDED to ours; other attributes
     (id, data-*) are passed through. Without this, attributes on the tag would be lost. --}}
<div {{ $attributes->merge(['class' => 'rounded-lg border p-4 '.($colors[$type] ?? $colors['info']), 'role' => 'alert']) }}>
    {{-- 📘 CONCEPT: Named slot — $title only exists when the caller passed <x-slot:title>. --}}
    @isset($title)
        <p class="font-semibold">{{ $title }}</p>
    @endisset

    {{-- 📘 CONCEPT: Default slot — everything between the tags that isn't a named slot. --}}
    <div class="text-sm">{{ $slot }}</div>
</div>
