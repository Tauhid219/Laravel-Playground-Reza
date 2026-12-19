<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Concept: an idempotent seeder for known demo accounts.
 *
 * Creates one user per role used later in the playground. Roles themselves
 * are attached in Phase 4 (manual roles table and spatie/laravel-permission);
 * until then the three accounts have the same access.
 *
 * All passwords are "password". Local demo data only, never production.
 */
class DemoUserSeeder extends Seeder
{
    /**
     * The demo accounts, keyed by email. Listed in README.md.
     *
     * @var array<string, string> email => name
     */
    public const USERS = [
        'admin@playground.test' => 'Admin Demo',
        'editor@playground.test' => 'Editor Demo',
        'user@playground.test' => 'User Demo',
    ];

    public const PASSWORD = 'password';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::USERS as $email => $name) {
            // 📘 CONCEPT: Idempotent seeding — firstOrNew + save instead of create(), so running
            // `php artisan db:seed` twice updates the accounts instead of failing on the unique email.
            // forceFill() because email_verified_at is not in the model's #[Fillable] list.
            User::query()->firstOrNew(['email' => $email])->forceFill([
                'name' => $name,
                'password' => self::PASSWORD, // hashed by the 'hashed' cast on User
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
