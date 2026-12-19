<?php

namespace Database\Seeders;

use App\Support\ModuleRegistry;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database: shared core first, then every enabled module.
     */
    public function run(ModuleRegistry $modules): void
    {
        $this->call(DemoUserSeeder::class);

        // 📘 CONCEPT: Convention over registration — each module's seeder is found by name
        // (Modules\{Name}\Database\Seeders\{Name}Seeder), so adding a module never means
        // editing this file. Disabled modules are skipped: their tables may not even exist.
        foreach ($modules->enabled()->keys() as $slug) {
            if ($seeder = $modules->seederFor($slug)) {
                $this->call($seeder);
            }
        }
    }
}
