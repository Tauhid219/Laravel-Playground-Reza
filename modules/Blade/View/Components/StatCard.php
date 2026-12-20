<?php

namespace Modules\Blade\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Concept: a class-based Blade component.
 *
 * Constructor arguments are the component's props:
 *   <x-blade::stat-card label="Orders" :value="42" :change="-3.5" />
 * Public properties and public methods are available in the view.
 * In a normal app: `php artisan make:component StatCard`.
 */
class StatCard extends Component
{
    // 📘 CONCEPT: Props — attributes matching constructor parameters (kebab-case in the tag,
    // camelCase here) become properties. Use :value="..." to pass PHP values, not strings.
    public function __construct(
        public string $label,
        public int|float $value,
        public ?float $change = null,
    ) {}

    /**
     * Logic that would clutter the template lives in the class.
     */
    public function trendColor(): string
    {
        return match (true) {
            $this->change === null => 'text-zinc-500',
            $this->change >= 0 => 'text-green-600 dark:text-green-400',
            default => 'text-red-600 dark:text-red-400',
        };
    }

    // 📘 CONCEPT: shouldRender — return false to render nothing at all (no empty wrapper).
    public function shouldRender(): bool
    {
        return $this->label !== '';
    }

    public function render(): View
    {
        // Class component views live outside Resources/views/components on purpose: that
        // folder is the anonymous component path. Blade would still pick this class first,
        // but a stat-card.blade.php there would look like an anonymous component.
        return view('blade::class-components.stat-card');
    }
}
