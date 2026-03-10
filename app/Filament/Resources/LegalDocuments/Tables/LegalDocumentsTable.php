<?php

namespace App\Filament\Resources\LegalDocuments\Tables;

use App\Models\LegalDocument;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class LegalDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    TextColumn::make('name')
                        ->label('models.legal_documents.name')
                        ->translateLabel()
                        ->weight(FontWeight::Bold)
                        ->color(fn(LegalDocument $legalDocument) => $legalDocument->trashed() ? 'danger' : null)
                        ->sortable()
                        ->searchable(),
                    TextColumn::make('started_at')
                        ->label('models.legal_documents.started_at')
                        ->translateLabel()
                        ->prefix(fn() => __('models.legal_documents.started_at') . ': ')
                        ->color('gray')
                        ->dateTime(),
                    TextColumn::make('deleted_at')
                        ->label('models.legal_documents.deleted_at')
                        ->translateLabel()
                        ->prefix(fn() => __('models.legal_documents.deleted_at') . ': ')
                        ->color('gray')
                ]),

            ])
            ->filters([
//                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->hidden(fn(LegalDocument $legalDocument) => $legalDocument->trashed()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
