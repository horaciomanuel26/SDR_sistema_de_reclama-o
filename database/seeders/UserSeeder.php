<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sdr.com'],
            [
                'name' => 'Test User',
                'tipo' => 'admin',
                'email_verified_at' => now(),
                'password' => 'adminsdr123',
            ],
        );
    }
}
