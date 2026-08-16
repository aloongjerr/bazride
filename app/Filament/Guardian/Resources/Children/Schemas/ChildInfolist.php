<?php

namespace App\Filament\Guardian\Resources\Children\Schemas;

use App\Models\Student;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ChildInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make()
                        ->contained(false)
                        ->schema([
                            SpatieMediaLibraryImageEntry::make('photo')
                                ->hiddenLabel()
                                ->disk('media')
                                ->conversion('thumb')
                                ->circular()
                                ->defaultImageUrl(fn(Student $record) => storage_assets()->url("placeholder/{$record->gender->value}.webp"))
                                ->extraAttributes([
                                    'class' => 'justify-center'
                                ]),
                        ])
                        ->grow(false),
                    Section::make()
                        ->contained(false)
                        ->schema([
                            TextEntry::make('identity_no')
                                ->label(__('models.students.identity_no')),
                            Section::make()
                                ->contained(false)
                                ->schema([
                                    TextEntry::make('gender')
                                        ->label(__('models.students.gender')),
                                    TextEntry::make('status'),
                                ])->columns([
                                    'default' => 2,
                                ]),

                        ])
                        ->columns([
                            'default' => 1,
                        ]),
                ])->from('sm')
            ]);
    }
}
