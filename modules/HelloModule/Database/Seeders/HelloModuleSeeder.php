<?php

namespace Modules\HelloModule\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\HelloModule\Models\Greeting;

/**
 * Concept: a module seeder.
 *
 * Database\Seeders\DatabaseSeeder finds this class by naming convention
 * (Modules\{Name}\Database\Seeders\{Name}Seeder) and runs it only while the
 * module is enabled. Run it alone with:
 *   php artisan db:seed --class="Modules\HelloModule\Database\Seeders\HelloModuleSeeder"
 */
class HelloModuleSeeder extends Seeder
{
    public function run(): void
    {
        // 📘 CONCEPT: Idempotent seeder — `php artisan db:seed` may run more than once. Seed only
        // an empty table, so a second run neither duplicates rows nor breaks unique columns.
        if (Greeting::query()->exists()) {
            return;
        }

        Greeting::factory()->create([
            'message' => 'Hello from a module! This row was created by HelloModuleSeeder.',
            'author' => 'HelloModule',
        ]);

        Greeting::factory()->count(4)->create();
    }
}
