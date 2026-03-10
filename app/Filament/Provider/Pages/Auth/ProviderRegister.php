<?php

namespace App\Filament\Provider\Pages\Auth;

use App\Models\Role;
use App\Models\User;
use Caresome\FilamentAuthDesigner\Pages\Auth\Register;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class ProviderRegister extends Register
{
//    public function form(Schema $schema): Schema
//    {
//        return $schema
//            ->components([
//                Section::make('Account Information')
//                ->schema([
//                    $this->getNameFormComponent(),
//                    $this->getEmailFormComponent(),
//                    $this->getPasswordFormComponent(),
//                    $this->getPasswordConfirmationFormComponent(),
//                ]),
//                Section::make('Business Information')
//                ->schema([
//                    $this->getBusinessNameFormComponent(),
//                    $this->getBusinessSsmFormComponent()
//                ])
//            ]);
//    }
//
//    protected function getBusinessNameFormComponent(): Component
//    {
//        return TextInput::make('business_name')
//            ->label('Business Name')
//            ->required()
//            ->minLength(3)
//            ->maxLength(255);
//    }
//
//    protected function getBusinessSsmFormComponent(): Component
//    {
//        return TextInput::make('business_ssm')
//            ->label('SSM No.')
//            ->required()
//            ->minLength(6)
//            ->maxLength(255);
//    }

    protected function handleRegistration(array $data): Model
    {
        $panel = filament()->getCurrentPanel();
        $guard = $panel->getAuthGuard();

        /**
         * @var User $user
         */
        $user = parent::handleRegistration($data);

        $role = Role::firstWhere([
            ['name', '=', 'provider'],
            ['guard_name', '=', $guard]
        ]);

        $user->assignRole($role);

        return $user;
    }
}
