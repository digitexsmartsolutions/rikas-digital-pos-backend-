<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $superAdmin = Role::create(['name' => 'super_admin']);
        $manager = Role::create(['name' => 'manager']);
        $associate = Role::create(['name' => 'associate']);

        // Create permissions
        $permissions = [
            // User management
            'create_users',
            'edit_users',
            'delete_users',
            'view_users',

            // Products
            'create_products',
            'edit_products',
            'delete_products',
            'view_products',

            // Sales
            'create_sales',
            'view_sales',
            'refund_sales',

            // Inventory
            'view_inventory',
            'manage_inventory',

            // Expenses
            'create_expenses',
            'view_expenses',
            'approve_expenses',

            // Reports
            'view_reports',
            'export_reports',

            // Settings
            'manage_settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $superAdmin->syncPermissions(Permission::all());

        $manager->syncPermissions([
            'create_products',
            'edit_products',
            'view_products',
            'view_inventory',
            'manage_inventory',
            'view_sales',
            'view_expenses',
            'approve_expenses',
            'view_reports',
        ]);

        $associate->syncPermissions([
            'create_sales',
            'view_sales',
            'refund_sales',
        ]);
    }
}
