<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingSeeder::class,
            ServiceSeeder::class,
            SolutionSeeder::class,
            ClientSeeder::class,
            PartnerSeeder::class,
            CategorySeeder::class,
            PostSeeder::class,
        ]);

        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@bahraltechnology.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('Super Admin');
    }
}
