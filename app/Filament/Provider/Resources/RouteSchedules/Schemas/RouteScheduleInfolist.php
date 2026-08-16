<?php

namespace App\Filament\Provider\Resources\RouteSchedules\Schemas;

use App\Enums\RouteScheduleSegmentEnum;
use App\Enums\RouteScheduleStatusEnum;
use App\Filament\Actions\ManageAction;
use App\Filament\Provider\Resources\RouteSchedules\RouteScheduleResource;
use App\Filament\Provider\Resources\Vehicles\VehicleResource;
use App\Models\Destination;
use App\Models\Location;
use App\Models\RouteSchedule;
use Filament\Actions\Action;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RouteScheduleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('session')
                    ->label(__('models.route_schedules.session')),
                TextEntry::make('vehicle.option_label')
                    ->label(__('models.vehicles.label'))
                    ->html()
                    ->url(fn(RouteSchedule $record) => VehicleResource::getUrl('view', ['record' => $record])),
                TextEntry::make('status')
                    ->iconColor(fn(RouteScheduleStatusEnum $state) => $state->getColor()),
                Tabs::make()
                    ->tabs([
                        Tabs\Tab::make('Route Trip Schedules')
                            ->schema([
                                RepeatableEntry::make('routeScheduleSegments')
                                    ->label(fn() => RouteScheduleSegmentEnum::TO_SCHOOL->getLabel())
                                    ->getStateUsing(fn(RouteSchedule $record) => $record
                                        ->routeScheduleSegments
                                        ->firstWhere('segment', RouteScheduleSegmentEnum::TO_SCHOOL)
                                        ->load('routeScheduleStops')
                                        ->routeScheduleStops
                                    )
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Pickup / Drop Location'),
                                        RepeatableEntry\TableColumn::make('Type'),
                                        RepeatableEntry\TableColumn::make('Scheduled Time')
                                    ])
                                    ->schema([
                                        TextEntry::make('pointable.option_label')
                                            ->label('Pickup / Drop Location')
                                            ->html(),
                                        TextEntry::make('pointable_type')
                                            ->label('Type')
                                            ->formatStateUsing(fn(string $state) => $state === Location::class ? 'Pickup' : 'Drop Off'),
                                        TextEntry::make('scheduled_time')
                                            ->label('Scheduled Time')
                                    ]),
                                RepeatableEntry::make('routeScheduleSegments')
                                    ->label(fn() => RouteScheduleSegmentEnum::FROM_SCHOOL->getLabel())
                                    ->getStateUsing(fn(RouteSchedule $record) => $record
                                        ->routeScheduleSegments
                                        ->firstWhere('segment', RouteScheduleSegmentEnum::FROM_SCHOOL)
                                        ->load('routeScheduleStops')
                                        ->routeScheduleStops
                                    )
                                    ->table([
                                        RepeatableEntry\TableColumn::make('Pickup / Drop Location'),
                                        RepeatableEntry\TableColumn::make('Type'),
                                        RepeatableEntry\TableColumn::make('Scheduled Time')
                                    ])
                                    ->schema([
                                        TextEntry::make('pointable.option_label')
                                            ->label('Pickup / Drop Location')
                                            ->html(),
                                        TextEntry::make('pointable_type')
                                            ->label('Type')
                                            ->formatStateUsing(fn(string $state) => $state === Destination::class ? 'Pickup' : 'Drop Off'),
                                        TextEntry::make('scheduled_time')
                                            ->label('Scheduled Time')
                                    ])
                            ])
                    ])
                    ->extraAttributes([
                        'class' => 'compact'
                    ])
                    ->columnSpanFull(),
            ])
            ->columns([
                'default' => 1,
                'sm' => 3,
                'lg' => 3,
            ]);
    }
}
