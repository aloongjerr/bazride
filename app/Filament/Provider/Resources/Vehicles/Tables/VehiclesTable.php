<?php

namespace App\Filament\Provider\Resources\Vehicles\Tables;

use App\Models\Vehicle;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Tapp\FilamentProgressBarColumn\Tables\Columns\ProgressBarColumn;

class VehiclesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('plate_no')
                            ->searchable(),
                        Split::make([
                            TextColumn::make('type')
                                ->color('gray')
                                ->icon('lucide-dot')
                                ->iconPosition(IconPosition::After)
                                ->grow(false),
                            TextColumn::make('seat_capacity')
                                ->formatStateUsing(fn(string $state) => __('models.vehicles.table.seat_capacity', ['count' => $state]))
                                ->color('gray'),
                        ]),

                    ]),
                    TextColumn::make('status')
                        ->grow(false)
                ]),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(fn(Builder $query) => $query->isOwned());
    }
}
