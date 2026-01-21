<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // --------------------------------------------------------------
        // List of Modules and Respective Permissions
        // --------------------------------------------------------------

        $systemModules = [
            'users',
            'roles',
            'permissions',
        ];

        $defaultPermissions = ['index', 'view', 'create', 'update', 'delete'];

        $specificModulesAndPermissions = [
            // 'reports' => ['export', 'download'],
        ];

        // --------------------------------------------------------------
        // Create regular permissions
        // --------------------------------------------------------------

        foreach ($systemModules as $module) {
            foreach ($defaultPermissions as $permission) {
                Permission::firstOrCreate([
                    'name'       => "{$module}.{$permission}",
                    'guard_name' => 'web',
                ]);
            }
        }

        // --------------------------------------------------------------
        // Create specific permissions
        // --------------------------------------------------------------

        foreach ($specificModulesAndPermissions as $module => $modulePermissions) {
            foreach ($modulePermissions as $permission) {
                Permission::firstOrCreate([
                    'name'       => "{$module}.{$permission}",
                    'guard_name' => 'web',
                ]);
            }
        }
    }
}
