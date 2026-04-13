<?php

namespace App\Filament\Provider\Resources\Routes\Pages;

use App\Enums\RouteTripSegmentEnum;
use App\Filament\Provider\Resources\Routes\RouteResource;
use App\Filament\Provider\Resources\Routes\Schemas\RouteForm;
use App\Models\Destination;
use App\Models\FetchArea;
use App\Models\User;
use App\Traits\HasRouteFormFields;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateRoute extends CreateRecord
{
    use CreateRecord\Concerns\HasWizard, HasRouteFormFields;

    protected static string $resource = RouteResource::class;
    protected static bool $canCreateAnother = false;

    public function getStartStep(): int
    {
        return 2;
    }

    public function getSteps(): array
    {
        return [
            static::getRouteStep(),
            static::getCreateRouteTripStep(),
        ];
    }

    protected function handleRecordCreation(array $data): Model
    {
        dd($data);
        return $this->wrapInDatabaseTransaction(function() use ($data) {
            $route = static::getModel()::create($data);

            $route_trips_data = [
                [
                    'segment' => RouteTripSegmentEnum::TO_SCHOOL,
                    'start_time' => '06:45 AM',
                ],
                [
                    'segment' => RouteTripSegmentEnum::FROM_SCHOOL,
                    'start_time' => '01:35 AM',
                ],
            ];

            $route->route_trips()->createMany($route_trips_data);

            return $route;
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResourceUrl('edit', ['step' => 2, ...$this->getRedirectUrlParameters()]);
    }
}
