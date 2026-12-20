<?php

namespace Modules\LivewireBasics\Livewire;

use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Concept: Livewire properties and actions.
 *
 * Public properties are the component's state: they are sent to the browser
 * and back on every request, and the view re-renders when they change.
 * Public methods are actions the browser can call (wire:click="increment").
 * Used as <livewire:livewire-basics::counter :start="5" />.
 */
class Counter extends Component
{
    public int $count = 0;

    // 📘 CONCEPT: #[Locked] — the browser can see this value but can't change it. Without it, a
    // user could edit the payload in DevTools and send step=1000. Public ≠ trusted.
    #[Locked]
    public int $step = 1;

    // 📘 CONCEPT: mount() — runs once, when the component is first created (like a constructor).
    // Its arguments come from the tag: :start="5" → $start = 5.
    public function mount(int $start = 0, int $step = 1): void
    {
        $this->count = $start;
        $this->step = $step;
    }

    public function increment(): void
    {
        $this->count += $this->step;
    }

    public function decrement(): void
    {
        $this->count -= $this->step;
    }

    // 📘 CONCEPT: Action parameters — wire:click="add(10)" passes 10. Treat them like user input:
    // they come from the browser. The int type hint rejects non-numeric values.
    public function add(int $amount): void
    {
        $this->count += max(-100, min(100, $amount));
    }

    public function resetCount(): void
    {
        // reset() restores the property's declared default (0), not the mount() value.
        $this->reset('count');
    }

    // 📘 CONCEPT: #[Computed] — a derived value, read as $this->parity in PHP and in the view.
    // Not sent to the browser and cached for the rest of the request.
    #[Computed]
    public function parity(): string
    {
        return $this->count % 2 === 0 ? 'even' : 'odd';
    }

    public function render(): View
    {
        return view('livewire-basics::livewire.counter');
    }
}
