<?php

namespace Modules\HelloModule\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\HelloModule\Models\Greeting;

/**
 * Concept: a factory inside a module.
 *
 * Linked to the model with #[UseFactory] on Greeting. The $model property is
 * the other half of the link: the factory guesses its model from its own
 * namespace too, and would guess wrong for the same reason.
 *
 * @extends Factory<Greeting>
 */
class GreetingFactory extends Factory
{
    /**
     * @var class-string<Greeting>
     */
    protected $model = Greeting::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'message' => fake()->randomElement(['Hello', 'Hi', 'Salam', 'Assalamu Alaikum', 'Namaskar', 'Hola', 'Bonjour']).', '.fake()->firstName().'!',
            'author' => fake()->name(),
        ];
    }
}
