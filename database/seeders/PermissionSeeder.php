<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'plan-type',
            'plan-type-create',
            'plan-type-edit',
            'plan-type-save',
            'plan-type-delete',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign to Admin role (ID 1)
        $role = \Spatie\Permission\Models\Role::find(1);
        if ($role) {
            $role->givePermissionTo($permissions);
        }
    }
}
