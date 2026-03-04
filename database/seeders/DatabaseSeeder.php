<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'admin@forristravel.uz'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'phone' => '+998901234567',
                'role' => 'admin',
                'language' => 'ru',
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        $manager = User::firstOrCreate(
            ['email' => 'manager@forristravel.uz'],
            [
                'name' => 'Manager',
                'password' => bcrypt('password'),
                'phone' => '+998901234568',
                'role' => 'manager',
                'language' => 'ru',
                'is_active' => true,
            ]
        );
        $manager->assignRole('manager');

        $client = User::firstOrCreate(
            ['email' => 'client@forristravel.uz'],
            [
                'name' => 'Test Client',
                'password' => bcrypt('password'),
                'phone' => '+998901234569',
                'role' => 'client',
                'language' => 'ru',
                'is_active' => true,
            ]
        );
        $client->assignRole('client');
    }
}
