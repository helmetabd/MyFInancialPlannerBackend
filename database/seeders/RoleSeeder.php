<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ["Super Admin", "Admin", "User"];
        foreach ($roles as $role) {
            Role::where('display_name', $role)->firstOrCreate([
                'display_name' => $role
            ]);
        }
    }
}
