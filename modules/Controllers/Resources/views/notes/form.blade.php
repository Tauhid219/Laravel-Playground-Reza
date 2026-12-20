{{--
    Shared by create and edit. Expects $action (URL), $method ('POST' or 'PUT') and an optional $note.
    old() refills the fields after a failed validation redirect.
--}}
<form method="POST" action="{{ $action }}" class="flex max-w-xl flex-col gap-6">
    @csrf

    {{-- 📘 CONCEPT: Method spoofing — HTML forms only send GET/POST. @method('PUT') adds a hidden
         _method field, and Laravel routes the POST to the resource's update action. --}}
    @if ($method !== 'POST')
        @method($method)
    @endif

    <flux:input name="title" :label="__('Title')" :value="old('title', $note?->title)" />

    <flux:textarea name="body" :label="__('Body')" rows="5">{{ old('body', $note?->body) }}</flux:textarea>

    <div class="flex gap-2">
        <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        <flux:button :href="route('demo.controllers.notes.index')" wire:navigate>{{ __('Cancel') }}</flux:button>
    </div>
</form>
