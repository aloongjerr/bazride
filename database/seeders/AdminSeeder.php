<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = [
            'name' => 'Super Admin',
            'email' => 'superadmin@bazride.com',
            'email_verified_at' => now(),
            'password' => bcrypt('as365412'),
        ];

        $user = User::create($superAdmin);

        $role = Role::firstWhere([
            ['name', '=', 'super_admin'],
            ['guard_name', '=', 'web']
        ]);

        $user->assignRole($role);
    }
}
