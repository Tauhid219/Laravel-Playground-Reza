<?php

namespace Modules\LivewireBasics\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\LivewireBasics\Models\GuestbookEntry;

/**
 * Seeds a few guestbook entries so the list isn't empty on first visit.
 */
class LivewireBasicsSeeder extends Seeder
{
    public function run(): void
    {
        // 📘 CONCEPT: Idempotent seeder — `php artisan db:seed` may run more than once. Seed only
        // an empty table, so a second run neither duplicates rows nor breaks unique columns.
        if (GuestbookEntry::query()->exists()) {
            return;
        }

        GuestbookEntry::factory()->count(3)->create();
    }
}
