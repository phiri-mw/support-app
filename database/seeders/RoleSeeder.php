<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'user', 'description' => 'Standard user who submits support tickets'],
            ['name' => 'department_owner', 'description' => 'Manages a department, its categories, and incoming tickets'],
            ['name' => 'admin', 'description' => 'Full system administrator'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
