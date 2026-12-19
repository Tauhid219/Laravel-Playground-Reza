{{--
    Feature dashboard: one card per enabled demo module.
    $modules comes from App\Support\ModuleRegistry::demos(), i.e. config/modules.php.
--}}
<x-layouts::app :title="__('Dashboard')">
    <div class="flex w-full flex-1 flex-col gap-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('Laravel Playground') }}</flux:heading>
            <flux:text class="mt-2">
                {{ __('Every Laravel feature as a self-contained module. Open a live demo, then read the key files.') }}
            </flux:text>
        </div>

        @if ($modules->isEmpty())
            <flux:callout icon="cube">
                <flux:callout.heading>{{ __('No modules enabled') }}</flux:callout.heading>
                <flux:callout.text>
                    {{ __('Create one with php artisan make:module Blog, or set enabled to true in config/modules.php.') }}
                </flux:callout.text>
            </flux:callout>
        @else
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($modules as $slug => $module)
                    <flux:card class="flex flex-col gap-4" data-module="{{ $slug }}">
                        <div class="flex items-start gap-3">
                            <flux:icon :name="$module['icon'] ?? 'cube'" class="mt-0.5 shrink-0 text-zinc-400" />

                            <div>
                                <flux:heading size="lg">{{ $module['title'] }}</flux:heading>
                                <flux:text class="mt-1">{{ $module['description'] }}</flux:text>
                            </div>
                        </div>

                        @if (! empty($module['key_files']))
                            <div>
                                <flux:text class="text-xs font-medium uppercase tracking-wide">{{ __('Key files') }}</flux:text>

                                <ul class="mt-2 space-y-1">
                                    @foreach ($module['key_files'] as $file)
                                        <li class="break-all font-mono text-xs text-zinc-600 dark:text-zinc-300">{{ $file }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- 📘 CONCEPT: Route::has() — a module may be enabled but broken (no route); don't crash the dashboard. --}}
                        @if (Route::has("demo.{$slug}.index"))
                            <div class="mt-auto pt-2">
                                <flux:button size="sm" variant="primary" icon-trailing="arrow-right" :href="route('demo.'.$slug.'.index')" wire:navigate>
                                    {{ __('Live demo') }}
                                </flux:button>
                            </div>
                        @endif
                    </flux:card>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts::app>
