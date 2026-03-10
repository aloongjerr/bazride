<?php

namespace App\Filament\Resources\Providers\Schemas;

use App\Enums\ProviderTypeEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;

class ProviderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('business_name')
                    ->required()
                    ->minLength(3)
                    ->columnSpanFull(),
                TextInput::make('business_ssm'),
                ToggleButtons::make('type')
                    ->options(ProviderTypeEnum::class)
                    ->inline()
                    ->grouped()
                ->default(ProviderTypeEnum::INDIVIDUAL),
                Textarea::make('business_address')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
