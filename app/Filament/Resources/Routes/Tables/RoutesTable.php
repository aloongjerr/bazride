<?php

namespace App\Filament\Resources\Routes\Tables;

use App\Models\Route;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class RoutesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('destination.name')
                    ->label(__('models.routes.destination_id'))
                    ->description(fn(Route $record) => new HtmlString("<small>{$record->destination->getFormatedPostcodeLabel()}</small>"))
                    ->formatStateUsing(fn(string $state) => str($state)->headline())
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('location.name')
                    ->label(__('models.routes.location_id'))
                    ->formatStateUsing(fn(string $state) => str($state)->headline())
                    ->weight(FontWeight::Bold)
                    ->searchable()
                    ->sortable()
                    ->color('gray')
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([]);
    }
}
