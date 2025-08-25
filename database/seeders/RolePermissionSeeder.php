<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Create permissions
        $permissions = [
            'view-dashboard',
            'manage-donations',
            'manage-pledges',
            'manage-users',
            'generate-reports',
            'manage-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::create(['name' => 'super_admin']);
        $donor = Role::create(['name' => 'donor']);

        // Assign permissions to super admin
        $superAdmin->givePermissionTo(Permission::all());
    }
}