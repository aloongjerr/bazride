<?php

namespace App\Filament\Provider\Resources\Routes\Pages;

use App\Enums\LocationTypeEnum;
use App\Enums\RouteStatusEnum;
use App\Enums\RouteTripSegmentEnum;
use App\Filament\Provider\Resources\Routes\RouteResource;
use App\Filament\Provider\Resources\Routes\Schemas\RouteForm;
use App\Models\Destination;
use App\Models\FetchArea;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteTrip;
use App\Models\User;
use App\Traits\HasRouteFormFields;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Components\Wizard\Step;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class CreateRoute extends CreateRecord
{
    use CreateRecord\Concerns\HasWizard, HasRouteFormFields;

    protected static string $resource = RouteResource::class;
    protected static bool $canCreateAnother = false;

//    public function getStartStep(): int
//    {
//        return 2;
//    }

    public function getSteps(): array
    {
        return [
            static::getRouteStep(),
            static::getCreateRouteTripStep(),
        ];
    }


    protected function handleRecordCreation(array $data): Model
    {
        $data['status'] = RouteStatusEnum::ACTIVE;

        return $this->wrapInDatabaseTransaction(function () use ($data) {

            /**
             * Create Route data
             * @var Route $route
             */
            $route = static::getModel()::query()->create($data);

            foreach (RouteTripSegmentEnum::cases() as $routeTripSegment) {
                $trip_stop_data = $data['trip_' . $routeTripSegment->value];

                $start_time = $trip_stop_data[0]['eta'];

                /**
                 * @var RouteTrip $route_trip
                 */
                $route_trip = $route->route_trips()->create([
                    'segment' => $routeTripSegment,
                    'start_time' => $start_time,
                ]);

                $trip_stop_ids = collect($trip_stop_data)->pluck('location_id')->toArray();

                $locationTypes = $this->getLocationsByIds($trip_stop_ids)->pluck('type', 'id')->toArray();

                $trip_stop_data_ready = collect($trip_stop_data)->map(function($item, $key) use ($locationTypes) {
                    $item['type'] = $locationTypes[$item['location_id']];
                    $item['stop_order'] = $key + 1;
                    return $item;
                });

                $route_trip->route_stops()->createMany($trip_stop_data_ready);
            }

            return $route;
        });
    }

    protected function getLocationsByIds(array $ids): Collection
    {
        return Location::query()->whereIn('id', $ids)->get();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResourceUrl('index');
    }
}
