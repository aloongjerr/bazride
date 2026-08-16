<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class PostcodeController extends Controller
{
    const FILE_URL = 'malaysia-postcodes/data/json/postcodes.json';

    /**
     * @param int|null $postcode
     * @return mixed
     */
    public function __invoke(int $postcode = null)
    {
        return $postcode === null ? $this->index() : $this->fetch($postcode);
    }

    protected function index()
    {
        return [];
    }

    protected function fetch(string $postcode)
    {
        $json = Storage::disk('json_data')->get(static::FILE_URL);

        $states = collect(json_decode($json, true)['states']);

        $data = collect($states)->map(function ($state) use ($postcode) {
            $cities = collect($state['cities'])->filter(function ($city) use ($postcode) {
                return in_array($postcode, $city['postcodes']);
            })->map(function ($city) use ($state) {
                return $city['name'];
            })->values();

             return [
                 'state' => $state['code'],
                 'city' => $cities->first(),
             ];
        })->filter(function ($state) {
            return !empty($state['city']) ;
        })->first();

        return response()->json($data);
    }
}
