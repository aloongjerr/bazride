<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalDocumentEnum;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Operation;

class LegalDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('name')
                    ->options(LegalDocumentEnum::class)
                    ->scopedUnique()
                    ->required()
                    ->disabledOn('edit')
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->required()
                    ->mergeTags(function (): array {
                        $items = collect(LegalDocumentEnum::cases())->map(fn($item) => $item->value . '_link');

                        return $items->toArray();
                    })
                    ->translatableTabs()
                    ->columnSpanFull(),
                Toggle::make('mark_as_new_release')
                    ->label('general.mark_as_new_release')
                    ->onColor('success')
                    ->visibleOn(Operation::Edit)
                    ->translateLabel()

            ]);
    }
}
