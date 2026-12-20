<?php

namespace Modules\LivewireBasics\Livewire;

use Illuminate\View\View;
use Livewire\Component;
use Modules\LivewireBasics\Http\Requests\StoreGuestbookEntryRequest;
use Modules\LivewireBasics\Models\GuestbookEntry;

/**
 * Concept: the LIVEWIRE way to handle a form — compare with GuestbookController.
 *
 * Request cycle: no page reload. wire:model keeps $name/$message in sync with
 * the inputs; validation errors appear while typing; wire:submit calls save()
 * over AJAX and only the changed HTML is updated.
 */
class GuestbookForm extends Component
{
    public string $name = '';

    public string $message = '';

    public ?string $savedMessage = null;

    /**
     * 📘 CONCEPT: rules() — the same rules as the classic form's Form Request.
     * Livewire also supports #[Validate('required|max:60')] on each property; a rules()
     * method is the better choice when rules are shared or built dynamically.
     *
     * @return array<string, list<string>>
     */
    protected function rules(): array
    {
        return StoreGuestbookEntryRequest::entryRules();
    }

    // 📘 CONCEPT: updated() lifecycle hook — runs after any property changes from the browser.
    // validateOnly() checks just that field, giving "as you type / on blur" feedback.
    public function updated(string $property): void
    {
        if (in_array($property, ['name', 'message'], true)) {
            $this->validateOnly($property);
        }
    }

    public function save(): void
    {
        // 📘 CONCEPT: validate() — on failure it throws, Livewire fills $errors and the rest of
        // this method doesn't run. Same idea as a Form Request, but no redirect.
        $validated = $this->validate();

        GuestbookEntry::query()->create([...$validated, 'source' => 'livewire']);

        $this->reset('name', 'message');
        $this->savedMessage = 'Saved by the Livewire form, without a page reload.';

        // 📘 CONCEPT: Events — tell other components on the page something happened.
        // EntryList listens with #[On('entry-added')] and re-renders its list.
        $this->dispatch('entry-added');
    }

    public function render(): View
    {
        return view('livewire-basics::livewire.guestbook-form', [
            'maxLength' => StoreGuestbookEntryRequest::MESSAGE_MAX_LENGTH,
        ]);
    }
}
