<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use AbdulmajeedJamaan\FilamentTranslatableTabs\TranslatableTabs;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Operation;

class LegalDocumentsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TranslatableTabs::make('legal_documents')
                    ->schema([
                        TextInput::make('name')
                            ->label('models.legal_documents.name')
                            ->translateLabel()
                            ->required()
                        ,
                        RichEditor::make('content')
                            ->label('models.legal_documents.content')
                            ->translateLabel()
                            ->toolbarButtons([
                                ['textColor', 'bold', 'italic', 'underline', 'strike', 'small', 'subscript', 'superscript', 'link'],
                                ['h1', 'h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                                ['bulletList', 'orderedList'],
                                ['grid', 'gridDelete', 'table', 'attachFiles'], // The `customBlocks` and `mergeTags` tools are also added here if those features are used.
                                ['horizontalRule'],
                                ['undo', 'redo'],
                                ['clearFormatting'],
                            ])
                            ->mergeTags([
                                'privacy_policy_link',
                                'acceptable_use_policy_link',
                                'service_level_agreement_link',
                                'data_processing_agreement_link',
                            ])
                    ])
                    ->columnSpanFull(),
                Toggle::make('mark_as_new_update')
                    ->label('general.mark_as_new_release')
                    ->translateLabel()
                    ->onColor('success')
                    ->hiddenOn([Operation::Create, Operation::View]),
            ]);
    }
}
