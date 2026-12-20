{{-- View of Modules\Blade\View\Components\StatCard. $label, $value, $change and trendColor() come from the class. --}}
<div {{ $attributes->class(['rounded-xl border border-zinc-200 p-4 dark:border-zinc-700']) }}>
    <flux:text>{{ $label }}</flux:text>
    <flux:heading size="xl">{{ $value }}</flux:heading>

    @isset($change)
        <p class="text-sm {{ $trendColor() }}">{{ $change >= 0 ? '+' : '' }}{{ $change }}%</p>
    @endisset
</div>
