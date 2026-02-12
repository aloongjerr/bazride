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

        $data = collect(json_decode($json, true)['states'])->where('cities.postcodes', $postcode);

        return $data;
    }
}
