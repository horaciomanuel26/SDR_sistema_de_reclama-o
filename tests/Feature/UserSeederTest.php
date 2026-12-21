<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_is_seeded_idempotently(): void
    {
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\UserSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@sdr.com',
            'tipo' => 'admin',
        ]);
        $this->assertSame(1, User::where('email', 'admin@sdr.com')->count());
        $this->assertTrue(Hash::check('adminsdr123', User::where('email', 'admin@sdr.com')->value('password')));
    }
}
