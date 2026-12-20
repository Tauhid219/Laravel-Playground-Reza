{{--
    📘 CONCEPT: Template inheritance — @extends must be the FIRST thing in the file. Nothing
    outside a @section is rendered: content placed outside sections silently disappears.
--}}
@extends('blade::layouts.classic')

@section('title', 'Classic layout with template inheritance')

@section('content')
    <flux:card class="flex flex-col gap-3">
        <flux:text>
            {{ __('This child view only fills sections. The layout decides where they appear.') }}
        </flux:text>

        <flux:text class="text-sm">{{ __('Rendered at :time', ['time' => $renderedAt]) }}</flux:text>

        <pre class="overflow-x-auto rounded-lg bg-zinc-100 p-3 text-xs dark:bg-zinc-900"><code>@verbatim@extends('blade::layouts.classic')

@section('title', 'Classic layout with template inheritance')

@section('content')
    ...
@endsection

@section('sidebar-note')
    @parent
    <p>Added by the child.</p>
@endsection@endverbatim</code></pre>
    </flux:card>

    <flux:card class="flex flex-col gap-2">
        <flux:heading>{{ __('Which style should I use?') }}</flux:heading>
        <flux:text class="text-sm">
            {{ __('Component layouts (x-layouts::app) are the default in new Laravel apps: data is passed as props and slots, explicitly. @@extends layouts still work and you will meet them in older projects; their sections are global names, which makes larger layouts harder to follow.') }}
        </flux:text>
    </flux:card>
@endsection

{{-- 📘 CONCEPT: @parent — keeps the layout's version of this section and adds to it. --}}
@section('sidebar-note')
    @parent
    <flux:text class="text-sm" data-test="child-note">{{ __('Added by the child view with @@parent.') }}</flux:text>
@endsection
