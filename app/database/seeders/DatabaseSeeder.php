<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SystemRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = SystemRole::firstOrCreate(['name' => 'Admin']);
        $customerRole = SystemRole::firstOrCreate(['name' => 'Customer']);

        User::factory()->create([
            'name' => 'Admin User',
            'firstname' => 'Admin',
            'lastname' => 'User',
            'email' => 'admin@example.com',
            'systemrole_id' => $adminRole->id,
        ]);
    }
}
