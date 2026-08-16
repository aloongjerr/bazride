<?php

namespace App\Filament\Guardian\Resources\Children\Tables;

use App\Data\Student\StudentData;
use App\Enums\StudentStatusEnum;
use App\Filament\Actions\TableActionGroup;
use App\Models\Student;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\Flex;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ChildrenTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    SpatieMediaLibraryImageColumn::make('photo')
                        ->label(__('models.students.photo'))
                        ->disk('media')
                        ->conversion('thumb')
                        ->circular()
                        ->imageSize('4rem')
                        ->defaultImageUrl(fn(Student $record) => storage_assets()->url("placeholder/{$record->gender->value}.webp"))
                        ->grow(false)
                        ->alignCenter(),
                    Stack::make([
                        TextColumn::make('name')
                            ->weight(FontWeight::SemiBold)
                            ->extraAttributes([
                                'class' => 'text-center sm:text-start'
                            ]),
                        TextColumn::make('gender')
                            ->size(TextSize::Small)
                            ->color('gray')
                            ->extraAttributes([
                                'class' => 'text-center sm:text-start'
                            ]),
                    ])
                        ->extraAttributes([
                            'class' => 'gap-1'
                        ])
                ])
                    ->from('sm')
            ])
            ->filters([
                //
            ])
            ->recordActions([
                TableActionGroup::make([
                    ViewAction::make()
                        ->modalHeading(fn(Student $record) => $record->name),
                    EditAction::make()
                        ->mutateDataUsing(function(array $data, Student $record) {
                            $data['status'] = $record->status === StudentStatusEnum::PENDING_VERIFICATION ? StudentStatusEnum::ACTIVE : $record->status;
                            return StudentData::prepareForUpdate($data);
                        }),
                ]),


            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->extraAttributes([
                'class' => 'index-table'
            ]);
    }
}
