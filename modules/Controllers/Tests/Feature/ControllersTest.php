<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Modules\Controllers\Models\Note;

beforeEach(function () {
    $this->skipIfModuleDisabled('controllers');
    $this->actingAs(User::factory()->create());
});

it('redirects guests to the login page', function () {
    auth()->logout();

    $this->get(route('demo.controllers.notes.index'))->assertRedirect(route('login'));
});

it('renders the landing page and the module route list', function () {
    $this->get(route('demo.controllers.index'))->assertOk();

    $this->get(route('demo.controllers.routes'))
        ->assertOk()
        ->assertSee('demo.controllers.notes.destroy')
        ->assertSee('NoteController@update');
});

describe('NoteController resource', function () {
    it('lists notes and adds the controller middleware header on index only', function () {
        $note = Note::factory()->create();

        $this->get(route('demo.controllers.notes.index'))
            ->assertOk()
            ->assertSee($note->title)
            ->assertHeader('X-Controller-Middleware', 'NoteController');

        $this->get(route('demo.controllers.notes.create'))
            ->assertOk()
            ->assertHeaderMissing('X-Controller-Middleware');
    });

    it('stores a valid note and redirects to it', function () {
        $response = $this->post(route('demo.controllers.notes.store'), [
            'title' => 'First note',
            'body' => 'Body text',
        ]);

        $note = Note::query()->sole();

        $response->assertRedirect(route('demo.controllers.notes.show', $note))
            ->assertSessionHas('status', 'Note created.');
        expect($note->title)->toBe('First note');
    });

    it('rejects an invalid note without storing it', function () {
        $this->from(route('demo.controllers.notes.create'))
            ->post(route('demo.controllers.notes.store'), ['title' => '', 'body' => ''])
            ->assertRedirect(route('demo.controllers.notes.create'))
            ->assertSessionHasErrors(['title', 'body']);

        expect(Note::query()->count())->toBe(0);
    });

    it('shows and edits an existing note', function () {
        $note = Note::factory()->create(['title' => 'Visible title']);

        $this->get(route('demo.controllers.notes.show', $note))->assertOk()->assertSee('Visible title');
        $this->get(route('demo.controllers.notes.edit', $note))->assertOk()->assertSee('Visible title');
    });

    it('updates a note through a spoofed PUT request', function () {
        $note = Note::factory()->create();

        $this->post(route('demo.controllers.notes.update', $note), [
            '_method' => 'PUT',
            'title' => 'Updated title',
            'body' => 'Updated body',
        ])->assertRedirect(route('demo.controllers.notes.show', $note));

        expect($note->fresh()->title)->toBe('Updated title');
    });

    it('deletes a note', function () {
        $note = Note::factory()->create();

        $this->delete(route('demo.controllers.notes.destroy', $note))
            ->assertRedirect(route('demo.controllers.notes.index'));

        expect(Note::query()->find($note->id))->toBeNull();
    });

    it('returns 404 for a note that does not exist', function () {
        $this->get(route('demo.controllers.notes.show', 999999))->assertNotFound();
    });
});

it('renders stats from the injected service in the invokable controller', function () {
    Note::factory()->count(3)->create();

    $this->get(route('demo.controllers.notes.stats'))
        ->assertOk()
        ->assertSeeInOrder(['Total notes', '3']);
});

it('removes its routes when the module is disabled', function () {
    $this->rebootWithModulesDisabled('controllers');

    expect(Route::has('demo.controllers.notes.index'))->toBeFalse();
});
