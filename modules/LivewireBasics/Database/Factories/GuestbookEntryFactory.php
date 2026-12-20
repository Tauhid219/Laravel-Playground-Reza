<?php

namespace Modules\LivewireBasics\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\LivewireBasics\Models\GuestbookEntry;

/**
 * @extends Factory<GuestbookEntry>
 */
class GuestbookEntryFactory extends Factory
{
    /**
     * @var class-string<GuestbookEntry>
     */
    protected $model = GuestbookEntry::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'message' => fake()->sentence(8),
            'source' => fake()->randomElement(['classic', 'livewire']),
        ];
    }
}
