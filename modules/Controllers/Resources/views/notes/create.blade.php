<x-demo-page :title="__('New note')" :description="__('NoteController@create shows this form; it POSTs to NoteController@store.')">
    @include('controllers::notes.form', [
        'action' => route('demo.controllers.notes.store'),
        'method' => 'POST',
        'note' => null,
    ])
</x-demo-page>
