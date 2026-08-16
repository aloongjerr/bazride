<?php

namespace App\Filament\Guardian\Pages\Auth;

use App\Models\Role;
use App\Models\User;
use Caresome\FilamentAuthDesigner\Pages\Auth\Register;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Model;

class GuardianRegister extends Register
{
    protected function handleRegistration(array $data): Model
    {
        $panel = filament()->getCurrentPanel();
        $guard = $panel->getAuthGuard();

        /**
         * @var User $user
         */
        $user = parent::handleRegistration($data);

        $role = Role::firstWhere([
            ['name', '=', 'guardian'],
            ['guard_name', '=', $guard]
        ]);

        $user->assignRole($role);

        return $user;
    }
}
