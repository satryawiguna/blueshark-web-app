<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SuperAdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // if (Role::where('name', 'superadmin')->exists()) {
        //     return;
        // }

        // $role = Role::create(['name' => 'superadmin']);
        // $user = User::first();
        // $user->assignRole($role);
    }
}
