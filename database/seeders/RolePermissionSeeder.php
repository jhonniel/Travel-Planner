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
        // Create permissions
        $permissions = [
            // Travel permissions
            'create-travel',
            'edit-travel',
            'delete-travel',
            'view-travel',
            'manage-travel-collaborators',

            // Itinerary permissions
            'create-itinerary',
            'edit-itinerary',
            'delete-itinerary',
            'view-itinerary',

            // Expense permissions
            'create-expense',
            'edit-expense',
            'delete-expense',
            'view-expense',
            'manage-expense-participants',

            // Chat permissions
            'send-message',
            'view-messages',

            // Profile permissions
            'edit-profile',
            'view-profile',

            // Admin permissions
            'manage-users',
            'view-all-travels',
            'manage-system',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // Assign permissions to admin role
        $adminRole->givePermissionTo(Permission::all());

        // Assign permissions to user role
        $userPermissions = [
            'create-travel',
            'edit-travel',
            'delete-travel',
            'view-travel',
            'manage-travel-collaborators',
            'create-itinerary',
            'edit-itinerary',
            'delete-itinerary',
            'view-itinerary',
            'create-expense',
            'edit-expense',
            'delete-expense',
            'view-expense',
            'manage-expense-participants',
            'send-message',
            'view-messages',
            'edit-profile',
            'view-profile',
        ];

        $userRole->givePermissionTo($userPermissions);
    }
}
