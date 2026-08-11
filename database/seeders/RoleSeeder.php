<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles
        $superAdmin = Role::create(['name' => 'super_admin']);
        $admin = Role::create(['name' => 'admin']);
        $agent = Role::create(['name' => 'agent']);
        
        // Crear permisos
        $permissions = [
            'view_all_leads',
            'manage_users',
            'manage_settings',
            'export_data'
        ];
        
        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }
        
        // Asignar permisos
        $admin->givePermissionTo(Permission::all());
        $superAdmin->givePermissionTo(Permission::all());
    }
}
