<?php

namespace App\Filament\Resources\LegalDocuments;

use App\Filament\Resources\LegalDocuments\Pages\CreateLegalDocuments;
use App\Filament\Resources\LegalDocuments\Pages\EditLegalDocuments;
use App\Filament\Resources\LegalDocuments\Pages\ListLegalDocuments;
use App\Filament\Resources\LegalDocuments\Pages\ViewLegalDocuments;
use App\Filament\Resources\LegalDocuments\Schemas\LegalDocumentsForm;
use App\Filament\Resources\LegalDocuments\Schemas\LegalDocumentsInfolist;
use App\Filament\Resources\LegalDocuments\Tables\LegalDocumentsTable;
use App\Models\LegalDocuments;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

class LegalDocumentsResource extends Resource
{
    protected static ?string $model = LegalDocuments::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return LegalDocumentsForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LegalDocumentsInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LegalDocumentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLegalDocuments::route('/'),
            'create' => CreateLegalDocuments::route('/create'),
            'view' => ViewLegalDocuments::route('/{record}'),
            'edit' => EditLegalDocuments::route('/{record}/edit'),
        ];
    }
}
