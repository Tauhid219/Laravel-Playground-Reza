<?php

namespace Modules\Routing\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Routing\Models\Article;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * @var class-string<Article>
     */
    protected $model = Article::class;

    /**
     * Define the model's default state: a published article.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'body' => fake()->paragraph(),
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }

    /**
     * An article that is not published yet.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => null,
        ]);
    }
}
