<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        Permission::create(['name' => 'view servers']);
        Permission::create(['name' => 'create servers']);
        Permission::create(['name' => 'edit servers']);
        Permission::create(['name' => 'delete servers']);
        Permission::create(['name' => 'approve requests']);
        Permission::create(['name' => 'view logs']);

        // Create Roles and Assign Permissions
        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo(Permission::all());

        $role = Role::create(['name' => 'user']);
        $role->givePermissionTo(['view servers', 'create servers']); // Example
    }
}
