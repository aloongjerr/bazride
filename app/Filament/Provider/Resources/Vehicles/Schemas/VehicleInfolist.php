<?php

namespace App\Filament\Provider\Resources\Vehicles\Schemas;

use App\Enums\RouteScheduleStatusEnum;
use App\Filament\Provider\Resources\RouteSchedules\RouteScheduleResource;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class VehicleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->compact()
                    ->schema([
                        TextEntry::make('type')
                            ->icon(fn($record) => $record->type->getIcon())
                            ->iconColor('primary')
                            ->alignCenter()
                            ->size(TextSize::Large)
                            ->hiddenLabel(),
                        TextEntry::make('plate_no')
                            ->alignCenter()
                            ->size(TextSize::Large)
                            ->hiddenLabel(),
                        TextEntry::make('seat_capacity')
                            ->formatStateUsing(fn($state) => __('models.vehicles.table.seat_capacity', ['count' => $state]))
                            ->alignCenter()
                            ->size(TextSize::Large)
                            ->hiddenLabel(),
                    ])
                    ->columns(['default' => 3])
                ->columnSpanFull(),
                RepeatableEntry::make('routeSchedules')
                    ->label(__('models.route_schedules.label_plural'))
                    ->table([
                        TableColumn::make('Name'),
                        TableColumn::make('Session'),
                        TableColumn::make('Status'),
                    ])
                    ->schema([
                        TextEntry::make('name')
                            ->url(fn($record) => RouteScheduleResource::getUrl('view', ['record' => $record])),
                        TextEntry::make('session'),
                        TextEntry::make('status')
                            ->iconColor(fn(RouteScheduleStatusEnum $state) => $state->getColor()),
                    ])
                    ->columnSpanFull()
            ]);
    }
}
