<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Role;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Waguilar\FilamentGuardian\Facades\Guardian;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
//                TextInput::make('password')
//                    ->password()
//                    ->revealable()
//                    ->required(),
//                TextInput::make('password_confirmation')
//                    ->password()
//                    ->revealable()
//                    ->requiredWith('password')
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->live()
                    ->preload()
                    ->afterStateUpdated(function (array $state, Set $set) {
                        $roles = Role::query()
                            ->whereIn('id', $state)
                            ->get();

                        if ($roles->contains('name', Guardian::getSuperAdminRoleName())) {
                            $set('is_admin', true);
                        }
                    })
                    ->searchable(),
                Toggle::make('is_admin')
                    ->columnSpanFull()
                    ->disabled(fn(User $record) => $record->hasRole(Guardian::getSuperAdminRoleName())),
            ]);
    }
}
