<?php

use App\Models\User;
use Database\Seeders\DemoUserSeeder;
use Illuminate\Support\Facades\Hash;

it('creates verified demo users that can log in with the documented password', function () {
    $this->seed();

    $users = User::query()->whereIn('email', array_keys(DemoUserSeeder::USERS))->get();

    expect($users)->toHaveCount(3)
        ->each(fn ($user) => $user->email_verified_at->not->toBeNull());

    expect(Hash::check('password', $users->first()->password))->toBeTrue();
});

it('can be run twice without duplicating demo users', function () {
    $this->seed();
    $this->seed();

    expect(User::query()->whereIn('email', array_keys(DemoUserSeeder::USERS))->count())->toBe(3);
});
