<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Gate;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // --------------------------------------------------------------
        // Create Roles.
        // --------------------------------------------------------------

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $user       = Role::firstOrCreate(['name' => 'user']);

        // --------------------------------------------------------------
        // Sync Permissions.
        // --------------------------------------------------------------

        // SuperAdmin.
        Gate::before(function ($user) {
            return $user->hasRole('super-admin') ? true : null;
        });

        // Admin: todo menos cosas críticas
        $admin->syncPermissions(
            Permission::whereNotIn('name', [
                'roles.delete',
                'permissions.delete',
            ])->get()
        );

        // User.
        $user->syncPermissions([
            'users.index',
        ]);



    }

}
