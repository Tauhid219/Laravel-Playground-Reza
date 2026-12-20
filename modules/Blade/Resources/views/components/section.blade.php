{{--
    Anonymous component used to lay out each demo on the index page:
    a heading, the live result (default slot) and, optionally, the source code.
    The code comes from Resources/snippets/*.txt as a plain string, so {{ }} escapes it
    and the browser shows the Blade tags instead of interpreting them.
--}}
@props([
    'heading',
    'code' => null,
])

<flux:card {{ $attributes->class('flex flex-col gap-4') }}>
    <flux:heading size="lg">{{ $heading }}</flux:heading>

    <div class="flex flex-col gap-3">{{ $slot }}</div>

    @if (filled($code))
        <pre class="overflow-x-auto rounded-lg bg-zinc-100 p-3 text-xs dark:bg-zinc-900"><code>{{ $code }}</code></pre>
    @endif
</flux:card>
