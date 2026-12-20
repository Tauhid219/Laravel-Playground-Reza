<?php

namespace Modules\Controllers\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Controllers\Models\Note;

/**
 * Seeds a few notes so the resource controller's index isn't empty.
 */
class ControllersSeeder extends Seeder
{
    public function run(): void
    {
        // 📘 CONCEPT: Idempotent seeder — `php artisan db:seed` may run more than once. Seed only
        // an empty table, so a second run neither duplicates rows nor breaks unique columns.
        if (Note::query()->exists()) {
            return;
        }

        Note::factory()->count(3)->create();
    }
}
