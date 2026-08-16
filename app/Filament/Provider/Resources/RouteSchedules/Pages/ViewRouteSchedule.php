<?php

namespace App\Filament\Provider\Resources\RouteSchedules\Pages;

use App\Events\RouteScheduleVehicleChange;
use App\Filament\Actions\ManageAction;
use App\Filament\Provider\Resources\RouteSchedules\RouteScheduleResource;
use App\Models\RouteSchedule;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewRouteSchedule extends ViewRecord
{
    protected static string $resource = RouteScheduleResource::class;

    public function getTitle(): string|Htmlable
    {
        return static::getRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->after(function(array $data, RouteSchedule $record) {
                    if($record->wasChanged('vehicle_id')){
                        $oldId = $record->getPrevious()['vehicle_id'];
                        RouteScheduleVehicleChange::dispatch($oldId,$record->vehicle);
                    }
                }),
            ManageAction::make()
                ->url(fn(RouteSchedule $record) => RouteScheduleResource::getUrl('manage', ['record' => $record]))
        ];
    }
}
