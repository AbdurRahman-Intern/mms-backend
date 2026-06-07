<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        $permissions = [
            'approve_project_workflow',
            'store_defence',
            'approve_hardcopy',
            'upload_final_pdf',
            'manage_users',
            'manage_projects',
            'view_projects',
            'manage_articles'
        ];

        foreach ($permissions as $permission){
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }

        // Roles

        $faculty_manager = Role::firstOrCreate([
            'name' => 'faculty_manager'
        ]);

        $super_admin = Role::firstOrCreate([
            'name' => 'super_admin'
        ]);

        $librarian = Role::firstOrCreate([
            'name' => 'librarian'
        ]);

        $faculty_manager->givePermissionTo([
            'approve_project_workflow',
            'store_defence',
            'approve_hardcopy',
            'upload_final_pdf',
            'view_projects'
        ]);

        $super_admin->givePermissionTo([
            'view_projects',
            'manage_users',
            'manage_projects',
            'manage_articles'
        ]);

        $librarian->givePermissionTo([
            'view_projects',
            'approve_hardcopy'
        ]);
    }
}
