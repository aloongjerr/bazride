<?php

namespace App\Filament\Guardian\Resources\Providers;

use App\Filament\Guardian\Resources\Providers\Pages\CreateProvider;
use App\Filament\Guardian\Resources\Providers\Pages\EditProvider;
use App\Filament\Guardian\Resources\Providers\Pages\ListProviders;
use App\Filament\Guardian\Resources\Providers\Schemas\ProviderForm;
use App\Filament\Guardian\Resources\Providers\Tables\ProvidersTable;
use App\Models\Provider;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProviderResource extends \App\Filament\Resources\Providers\ProviderResource
{

    public static function getLabel(): ?string
    {
        return __('models.providers.label');
    }

    public static function getPluralLabel(): ?string
    {
        return __('models.providers.label_plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('models.providers.label_navigation.guardian');
    }

    public static function form(Schema $schema): Schema
    {
        return ProviderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProvidersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProviders::route('/'),
            'create' => CreateProvider::route('/create'),
            'edit' => EditProvider::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->active();
    }
}
