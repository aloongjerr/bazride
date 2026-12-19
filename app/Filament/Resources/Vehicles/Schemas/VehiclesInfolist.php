<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use App\Filament\Resources\Providers\Pages\ViewProvider;
use App\Models\Vehicle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;

class VehiclesInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->compact()
                    ->components([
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
                Section::make('Provider Details')
                    ->columns(['sm' => 2])
                    ->components([
                        TextEntry::make('provider.business_name')
                            ->label(__('models.providers.business_name'))
                            ->color(Color::Blue)
                            ->icon(Heroicon::Eye)
                            ->iconPosition(IconPosition::After)
                            ->url(fn(Vehicle $record) => ViewProvider::getUrl(['record' => $record], panel: 'nakhoda')),
                        TextEntry::make('provider.ssm')
                            ->label(__('models.providers.ssm')),
                        TextEntry::make('provider.type')
                            ->label(__('models.providers.type')),
                        TextEntry::make('provider.postcode')
                            ->label(__('models.providers.address'))
                            ->getStateUsing(fn(Vehicle $record) => "{$record->provider->postcode} {$record->provider->city}, {$record->provider->state->getLabel()}"),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
