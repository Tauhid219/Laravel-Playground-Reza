<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Modules\LivewireBasics\Models\GuestbookEntry;

beforeEach(function () {
    $this->skipIfModuleDisabled('livewire-basics');
});

/**
 * Invalid inputs that BOTH forms must reject with an error on the given field.
 *
 * @return array<string, array{array<string, string>, string}>
 */
function invalidGuestbookInputs(): array
{
    return [
        'missing name' => [['name' => '', 'message' => 'A long enough message'], 'name'],
        'name too long' => [['name' => str_repeat('a', 61), 'message' => 'A long enough message'], 'name'],
        'message too short' => [['name' => 'Reza', 'message' => 'Hi'], 'message'],
        'message too long' => [['name' => 'Reza', 'message' => str_repeat('a', 281)], 'message'],
    ];
}

it('redirects guests to the login page', function () {
    $this->get(route('demo.livewire-basics.index'))->assertRedirect(route('login'));
});

it('renders the page with all three components', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('demo.livewire-basics.index'))
        ->assertOk()
        ->assertSeeLivewire('livewire-basics::counter')
        ->assertSeeLivewire('livewire-basics::guestbook-form')
        ->assertSeeLivewire('livewire-basics::entry-list');
});

describe('Counter', function () {
    it('starts from the mount() value and runs actions', function () {
        Livewire::test('livewire-basics::counter', ['start' => 5])
            ->assertSet('count', 5)
            ->call('increment')
            ->assertSet('count', 6)
            ->assertSee('even')
            ->call('add', 10)
            ->assertSet('count', 16)
            ->call('resetCount')
            ->assertSet('count', 0);
    });

    it('clamps the amount passed to add()', function () {
        Livewire::test('livewire-basics::counter')
            ->call('add', 5000)
            ->assertSet('count', 100);
    });

    it('refuses changes to the locked step property from the browser', function () {
        Livewire::test('livewire-basics::counter')
            ->set('step', 1000);
    })->throws(CannotUpdateLockedPropertyException::class);
});

describe('Classic form', function () {
    it('stores a valid entry and redirects with a flash message', function () {
        $this->actingAs(User::factory()->create())
            ->post(route('demo.livewire-basics.entries.store'), ['name' => 'Reza', 'message' => 'Hello from the classic form'])
            ->assertRedirect(route('demo.livewire-basics.index').'#classic-form')
            ->assertSessionHas('status');

        expect(GuestbookEntry::query()->sole())
            ->name->toBe('Reza')
            ->source->toBe('classic');
    });

    it('rejects invalid input with a redirect back', function (array $input, string $field) {
        $this->actingAs(User::factory()->create())
            ->post(route('demo.livewire-basics.entries.store'), $input)
            ->assertSessionHasErrors($field);

        expect(GuestbookEntry::query()->count())->toBe(0);
    })->with(invalidGuestbookInputs());
});

describe('Livewire form', function () {
    it('saves a valid entry, resets the fields and notifies the list', function () {
        Livewire::test('livewire-basics::guestbook-form')
            ->set('name', 'Reza')
            ->set('message', 'Hello from the Livewire form')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('name', '')
            ->assertSet('message', '')
            ->assertSee('Saved by the Livewire form')
            ->assertDispatched('entry-added');

        expect(GuestbookEntry::query()->sole()->source)->toBe('livewire');
    });

    it('rejects the same invalid input as the classic form', function (array $input, string $field) {
        Livewire::test('livewire-basics::guestbook-form')
            ->set('name', $input['name'])
            ->set('message', $input['message'])
            ->call('save')
            ->assertHasErrors($field);

        expect(GuestbookEntry::query()->count())->toBe(0);
    })->with(invalidGuestbookInputs());

    it('validates a field as soon as it is updated', function () {
        Livewire::test('livewire-basics::guestbook-form')
            ->set('message', 'Hi')
            ->assertHasErrors('message')
            ->assertHasNoErrors('name');
    });
});

it('refreshes the entry list when an entry is added', function () {
    $list = Livewire::test('livewire-basics::entry-list')->assertSee('No entries yet.');

    GuestbookEntry::factory()->create(['message' => 'Fresh entry']);

    $list->dispatch('entry-added')->assertSee('Fresh entry');
});

it('removes its routes when the module is disabled', function () {
    $this->rebootWithModulesDisabled('livewire-basics');

    expect(Route::has('demo.livewire-basics.index'))->toBeFalse();
});
