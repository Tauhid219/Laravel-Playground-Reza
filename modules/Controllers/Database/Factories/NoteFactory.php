<?php

namespace Modules\Controllers\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Controllers\Models\Note;

/**
 * @extends Factory<Note>
 */
class NoteFactory extends Factory
{
    /**
     * @var class-string<Note>
     */
    protected $model = Note::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'body' => fake()->paragraph(),
        ];
    }
}
