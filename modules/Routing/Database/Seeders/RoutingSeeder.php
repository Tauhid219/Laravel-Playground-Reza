<?php

namespace Modules\Routing\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Routing\Models\Article;

/**
 * Seeds the articles that the demo links on /demo/routing point to.
 * The slugs are fixed so the links always work after migrate:fresh --seed.
 */
class RoutingSeeder extends Seeder
{
    public const PUBLISHED_SLUG = 'hello-routing';

    public const DRAFT_SLUG = 'unpublished-draft';

    public function run(): void
    {
        // 📘 CONCEPT: Idempotent seeder — `php artisan db:seed` may run more than once. Seed only
        // an empty table, so a second run neither duplicates rows nor breaks unique columns.
        if (Article::query()->exists()) {
            return;
        }

        Article::factory()->create([
            'title' => 'Hello, routing',
            'slug' => self::PUBLISHED_SLUG,
        ]);

        Article::factory()->draft()->create([
            'title' => 'An unpublished draft',
            'slug' => self::DRAFT_SLUG,
        ]);

        Article::factory()->count(2)->create();
    }
}
