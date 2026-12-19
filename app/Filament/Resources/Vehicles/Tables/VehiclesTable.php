<?php

namespace App\Filament\Resources\Vehicles\Tables;

use App\Models\Vehicle;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VehiclesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('plate_no')
            ->columns([
                Split::make([
                    TextColumn::make('plate_no')
                        ->searchable(),
                    TextColumn::make('provider.business_name')
                        ->description(fn(Vehicle $record) => $record->provider->ssm)
                        ->searchable(),
                    Stack::make([
                        TextColumn::make('type')
                            ->color('gray')
                            ->grow(false),
                        TextColumn::make('seat_capacity')
                            ->formatStateUsing(fn(string $state) => __('models.vehicles.table.seat_capacity', ['count' => $state]))
                            ->color('gray'),
                    ])->grow(false),
                ])
                    ->from('sm'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
            ]);
    }
}
