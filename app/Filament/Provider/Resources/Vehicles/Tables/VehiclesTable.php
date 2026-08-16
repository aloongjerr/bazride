<?php

namespace App\Filament\Provider\Resources\Vehicles\Tables;

use App\Enums\VehicleStatusEnum;
use App\Filament\Actions\TableActionGroup;
use App\Models\Vehicle;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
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
                    SelectColumn::make('status')
                        ->options(VehicleStatusEnum::class)
                        ->native(false)
                        ->selectablePlaceholder(false)
                        ->grow(false)
                        ->afterStateUpdated(function () {
                            Notification::make()
                                ->success()
                                ->title(__('filament-panels::resources/pages/edit-record.notifications.saved.title'))
                                ->send();
                        }),
                ])
                ->from('sm'),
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
            ->modifyQueryUsing(fn(Builder $query) => $query->ownedByProvider());
    }
}
