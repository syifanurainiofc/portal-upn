<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@upn.ac.id'],
            [
                'name' => 'Administrator UPN',
                'password' => Hash::make(env('SEED_DEFAULT_PASSWORD', 'password')),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@upn.ac.id'],
            [
                'name' => 'Editor UPN',
                'password' => Hash::make(env('SEED_DEFAULT_PASSWORD', 'password')),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );
    }
}
