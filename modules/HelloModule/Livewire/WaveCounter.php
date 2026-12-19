<?php

namespace Modules\HelloModule\Livewire;

use Illuminate\View\View;
use Livewire\Component;

/**
 * Concept: a Livewire component that lives in a module.
 *
 * Generated with `php artisan make:livewire hello-module::wave-counter --class`
 * and used as <livewire:hello-module::wave-counter /> thanks to
 * Livewire::addNamespace() in HelloModuleServiceProvider.
 */
class WaveCounter extends Component
{
    public int $waves = 0;

    public function wave(): void
    {
        $this->waves++;
    }

    public function render(): View
    {
        // 📘 CONCEPT: Fixed view name — make:livewire wrote a broken, path-based name here
        // because the view isn't under resources/views. Module views use the namespace.
        return view('hello-module::livewire.wave-counter');
    }
}
