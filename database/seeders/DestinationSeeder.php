<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DestinationSeeder extends Seeder
{

    private array $gov_files = [
        "malaysia-schools/data/json/gov/senarai-sekolah-rendah.json",
        "malaysia-schools/data/json/gov/senarai-sekolah-menengah.csv.json",
    ];
    private array $private_files = [
        "malaysia-schools/data/json/swasta/chinese_private_schools.json",
        "malaysia-schools/data/json/swasta/ekspatriat_schools.json",
        "malaysia-schools/data/json/swasta/international_schools.json",
        "malaysia-schools/data/json/swasta/menengah_agama.json",
        "malaysia-schools/data/json/swasta/menengah_akademik.json",
        "malaysia-schools/data/json/swasta/pendidikan_khas.json",
        "malaysia-schools/data/json/swasta/rendah_agama.json",
        "malaysia-schools/data/json/swasta/rendah_akademik.json",
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect($this->gov_files)->each(fn(string $file) => $this->processJsonFile($file));
        collect($this->private_files)->each(fn(string $file) => $this->processJsonFile($file));
    }

    protected function processJsonFile(string $file): void
    {
        $json = Storage::disk('json_data')->get($file);
        $data = collect(json_decode($json, true));

        Destination::query()->insert($data->map(function (array $item) {
            $item['created_at'] = now();
            $item['updated_at'] = now();

            return $item;
        })->toArray());
    }
}
