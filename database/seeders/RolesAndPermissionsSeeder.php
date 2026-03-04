<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage-tours',
            'manage-hotels',
            'manage-flights',
            'manage-bookings',
            'manage-users',
            'manage-blog',
            'manage-settings',
            'view-admin',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions([
            'manage-tours',
            'manage-hotels',
            'manage-flights',
            'manage-bookings',
            'manage-blog',
            'view-admin',
        ]);

        $client = Role::firstOrCreate(['name' => 'client']);
    }
}
