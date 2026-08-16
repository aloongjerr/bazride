<?php

namespace App\Services;


use App\Models\Destination;
use App\Models\Location;
use App\Models\Vehicle;
use Ashiqfardus\LaravelFuzzySearch\FuzzySearch;
use Illuminate\Database\Eloquent\Builder;

class FuzzySearchService
{
    public function searchVehicle(string $search)
    {
        return Vehicle::search($search)
            ->take(50)
            ->get();
    }
    public static function searchLocation(string $search)
    {
        return Location::search($search)
            ->take(50)
            ->get();
    }
    public static function searchDestination(string $search)
    {
        return Destination::search($search)
            ->take(50)
            ->get();
    }
}
