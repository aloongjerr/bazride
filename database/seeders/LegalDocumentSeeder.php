<?php

namespace Database\Seeders;

use App\Enums\LegalDocumentEnum;
use App\Models\LegalDocument;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LegalDocumentSeeder extends Seeder
{
    private array $documents = [
        [
            'name' => LegalDocumentEnum::TERMS_FOR_PROVIDER,
        ]
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect($this->documents)->each(function (array $document) {
            LegalDocument::query()->create([
                'name' => $document['name'],
                'content' => $document['content'] ?? [
                    'en' => '<p>Test</p>',
                    'ms' => '<p>Test</p>',
                ],
                'started_at' => now()
            ]);
        });
    }
}
