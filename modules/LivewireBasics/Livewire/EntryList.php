<?php

namespace Modules\LivewireBasics\Livewire;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\LivewireBasics\Models\GuestbookEntry;

/**
 * Concept: a component that reacts to another component's event.
 */
class EntryList extends Component
{
    // 📘 CONCEPT: #[On] — this method runs when 'entry-added' is dispatched. An empty body is
    // enough: handling an event triggers a re-render, and the computed list is re-queried.
    #[On('entry-added')]
    public function refreshList(): void {}

    /**
     * 📘 CONCEPT: Why computed and not a public property — a public $entries collection would
     * be serialized to the browser on every request. Computed values stay on the server.
     *
     * @return Collection<int, GuestbookEntry>
     */
    #[Computed]
    public function entries(): Collection
    {
        return GuestbookEntry::query()->latest('id')->limit(8)->get();
    }

    public function render(): View
    {
        return view('livewire-basics::livewire.entry-list');
    }
}
