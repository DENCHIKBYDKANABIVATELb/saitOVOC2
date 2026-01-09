<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $farmerRole = Role::create(['name' => 'farmer']);
        $customerRole = Role::create(['name' => 'customer']);

        // Create permissions
        $permissions = [
            // Product permissions
            'view products',
            'create products',
            'edit products',
            'delete products',
            'manage products',
            
            // Order permissions
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',
            'manage orders',
            
            // Farmer permissions
            'view farmers',
            'create farmers',
            'edit farmers',
            'delete farmers',
            'manage farmers',
            
            // Admin permissions
            'view admin panel',
            'manage users',
            'manage categories',
            'manage reviews',
            'manage payments',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());
        
        $farmerRole->givePermissionTo([
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view orders',
            'edit orders',
        ]);
        
        $customerRole->givePermissionTo([
            'view products',
            'create orders',
            'view orders',
        ]);
    }
}

