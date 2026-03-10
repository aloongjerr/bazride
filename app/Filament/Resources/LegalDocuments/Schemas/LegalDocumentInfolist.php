<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalDocumentEnum;
use App\Enums\LocaleEnum;
use App\Models\LegalDocument;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class LegalDocumentInfolist
{
    public static function configure(Schema $schema): Schema
    {

        return $schema
            ->components([
                TextEntry::make('started_at')
                    ->label('models.legal_documents.started_at')
                    ->translateLabel(),
                TextEntry::make('status')
                    ->getStateUsing(fn(LegalDocument $legalDocument) => __('general.' . ($legalDocument->trashed() ? 'deprecated' : 'active')))
                    ->suffix(fn(LegalDocument $legalDocument) => $legalDocument->trashed() ? ' (' . $legalDocument->deleted_at->toFormattedDateString() . ')' : null)
                    ->color(fn(LegalDocument $legalDocument) => $legalDocument->trashed() ? 'danger' : 'success'),
                Tabs::make('content')
                    ->tabs(fn(LegalDocument $record) => static::getContentTabs($record))
                    ->columnSpanFull(),
            ]);
    }

    protected static function getContentTabs(LegalDocument $record): array
    {
        $content = $record->getTranslations('content');

        $locales = collect($content)->map(function ($item, $key) {
            return LocaleEnum::tryFrom($key);
        });

        return collect($locales)
            ->map(fn(LocaleEnum $locale) => Tabs\Tab::make($locale->getLabel())
                ->schema([
                    TextEntry::make("content_{$locale->value}")
                        ->getStateUsing(fn(LegalDocument $record) => $content[$locale->value])
                        ->formatStateUsing(fn(string $state) => static::formatContentState($state))
                        ->extraAttributes(['class' => 'rich-renderer'])
                        ->hiddenLabel()
                        ->columnSpanFull()
                ]))->toArray();
    }

    protected static function formatContentState(string $state)
    {
        $mergeTags = [
            ...static::getLegalDocumentTags()
        ];

        return RichContentRenderer::make($state)
            ->mergeTags($mergeTags);
    }

    protected static function getLegalDocumentTags(): array
    {
        return collect(LegalDocumentEnum::cases())
            ->mapWithKeys(function (LegalDocumentEnum $item) {
                return [
                    $item->getLinkId() => $item->getLink()
                ];
            })->toArray();
    }
}
