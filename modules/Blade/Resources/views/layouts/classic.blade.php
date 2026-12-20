{{--
    A CLASSIC layout: child views fill it with @extends + @section, and the layout prints
    the sections with @yield. This was Laravel's main layout style before components.

    To keep the sidebar and styles, this classic layout itself uses the starter kit's
    component layout. Both styles can be mixed like this.
--}}
<x-layouts::app :title="View::yieldContent('title', 'Blade')">
    <div class="flex w-full flex-1 flex-col gap-6">
        <div class="flex flex-col gap-2">
            <flux:link :href="route('demo.blade.index')" variant="subtle" class="text-sm" wire:navigate>&larr; {{ __('Back to the Blade demo') }}</flux:link>

            {{-- 📘 CONCEPT: @yield with a default — used when the child defines no 'title' section. --}}
            <flux:heading size="xl" level="1">@yield('title', 'Untitled page')</flux:heading>
        </div>

        <flux:separator />

        @yield('content')

        {{-- 📘 CONCEPT: @section ... @show — defines a section AND prints it right away. A child can
             replace it, or keep this content and add to it with @parent. --}}
        @section('sidebar-note')
            <flux:text class="text-sm">{{ __('This note comes from the layout.') }}</flux:text>
        @show
    </div>
</x-layouts::app>
