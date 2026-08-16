<?php

namespace App\Filament\Provider\Resources\RouteSchedules\Pages;

use App\Data\Route\RouteScheduleData;
use App\Filament\Provider\Resources\RouteSchedules\RouteScheduleResource;
use App\Models\RouteSchedule;
use App\Traits\HasIconHeading;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Contracts\Support\Htmlable;

class ManageRouteSchedules extends ManageRecords
{
    use HasIconHeading;

    protected static string $resource = RouteScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->createAnother(false)
                ->mutateDataUsing(fn(array $data) => RouteScheduleData::prepareForCreate($data))
                ->successRedirectUrl(fn(RouteSchedule $record) => RouteScheduleResource::getUrl('manage', ['record' => $record->getKey()])),
        ];
    }
}
