<?php

namespace App\Filament\Guardian\Resources\Children;

use App\Enums\NavigationGroupGuardian;
use App\Filament\Guardian\Resources\Children\Pages\ListChildren;
use App\Filament\Guardian\Resources\Children\Pages\ManageChildren;
use App\Filament\Guardian\Resources\Children\Pages\ViewChild;
use App\Filament\Guardian\Resources\Children\Schemas\ChildForm;
use App\Filament\Guardian\Resources\Children\Schemas\ChildInfolist;
use App\Filament\Guardian\Resources\Children\Tables\ChildrenTable;
use App\Filament\Resources\Students\StudentResource;
use App\Models\User;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;
use Waguilar\FilamentGuardian\Concerns\HasResourcePolicy;

class ChildResource extends StudentResource
{

    protected static string|BackedEnum|null $navigationIcon = 'tabler-users-group';

    protected static ?int $navigationSort = 51;


    public static function getLabel(): ?string
    {
        return __('models.students.label.guardian');
    }

    public static function getPluralLabel(): ?string
    {
        return __('models.students.label_plural.guardian');
    }

    public static function getNavigationLabel(): string
    {
        return __('models.students.label_navigation.guardian');
    }

    public static function form(Schema $schema): Schema
    {
        return ChildForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ChildInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChildrenTable::configure($table);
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
            'index' => ManageChildren::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();

        return parent::getEloquentQuery()
            ->whereBelongsTo($user->guardian, 'guardian');
    }
}
