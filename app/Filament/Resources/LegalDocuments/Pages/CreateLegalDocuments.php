<?php

namespace App\Filament\Resources\LegalDocuments\Pages;

use App\Filament\Resources\LegalDocuments\LegalDocumentsResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLegalDocuments extends CreateRecord
{
    protected static string $resource = LegalDocumentsResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = str($data['name']['en'])->snake()->value();
        $data['started_at'] = now();

        return $data;
    }
}
