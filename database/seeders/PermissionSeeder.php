<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        Permission::query()->delete();
        Role::query()->delete();
        
        $adminRole = Role::create(['name' => 'Admin']);
        $userRole = Role::create(['name' => 'User']);
        
        $departments = Department::all();
        
        foreach ($departments as $dept) {
            Permission::create([
                'name' => 'r.' . $dept->permission_path . '.*',
            ]);
            Permission::create([
                'name' => 'rw.' . $dept->permission_path . '.*',
            ]);
        }
        
        $adminRole->givePermissionTo(Permission::all());
        
        $admin = \App\Models\User::first();
        if ($admin) {
            $admin->assignRole($adminRole);
        }
        
        $this->command->info('Created ' . Permission::count() . ' permissions');
    }
}