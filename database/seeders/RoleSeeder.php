<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    private array $roles = [
        'super_admin',
        'admin',
        'provider',
        'guardian',
    ];
    public function run(): void
    {
        collect($this->roles)->each(function (string $role) {
           Role::create(['name' => $role, 'guard_name' => 'web']);
        });
    }
}
