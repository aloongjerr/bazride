<?php

namespace App\Filament\Provider\Resources\Routes\Schemas;

use App\Enums\RouteScheduleSegmentEnum;
use App\Enums\RouteStatusEnum;
use App\Facades\Bazride;
use App\Models\Route;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class RouteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('models.routes.infolist.sections.route_information.label'))
                    ->schema(static::getRouteInformationSchema())
                    ->columns(['default' => 2])
                ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function getRouteInformationSchema(): array
    {
        return [
            TextEntry::make('name')
                ->label(__('models.routes.name'))
                ->columnSpanFull(),
            TextEntry::make('one_way_fee_amount')
                ->label(__('models.routes.one_way_fee_amount'))
                ->money(Bazride::getCurrency())
                ->icon('mdi-arrow-right-bottom')
                ->default(fn() => __('models.routes.table.na'))
                ->color(fn(?string $state) => $state !== __('models.routes.table.na') ? 'info' : 'warning'),
            TextEntry::make('round_trip_fee_amount')
                ->label(__('models.routes.round_trip_fee_amount'))
                ->money(Bazride::getCurrency())
                ->icon('mdi-repeat')
                ->color('info'),
            TextEntry::make('status')
            ->iconColor(fn(RouteStatusEnum $state) => $state->getColor()),
            IconEntry::make('is_negotiable')
                ->label(__('models.routes.form.is_negotiable'))
                ->boolean(),
            TextEntry::make('negotiation_notes')
                ->label(__('models.routes.negotiation_notes'))
                ->columnSpanFull()
                ->visible(fn(Route $record) => $record->is_negotiable)
        ];
    }
}
