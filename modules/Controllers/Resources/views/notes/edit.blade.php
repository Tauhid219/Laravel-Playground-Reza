<x-demo-page :title="__('Edit note')" :description="__('NoteController@edit shows this form; it sends PUT to NoteController@update.')">
    @include('controllers::notes.form', [
        'action' => route('demo.controllers.notes.update', $note),
        'method' => 'PUT',
        'note' => $note,
    ])
</x-demo-page>
