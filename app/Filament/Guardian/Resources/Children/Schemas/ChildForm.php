<?php

namespace App\Filament\Guardian\Resources\Children\Schemas;

use App\Enums\GenderEnum;
use App\Enums\StudentIdentityTypeEnum;
use App\Filament\Schemas\Components\PostcodeFieldSet;
use App\Models\Destination;
use App\Models\Student;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ChildForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make([
                    'md' => 2
                ])
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('photo')
                            ->label(__('models.students.photo'))
                            ->disk('media')
                            ->avatar()
                            ->imageEditor()
                            ->imageEditorMode(2)
                            ->imageAspectRatio('1:1')
                            ->automaticallyOpenImageEditorForAspectRatio()
                            ->automaticallyResizeImagesMode('cover')
                            ->automaticallyResizeImagesToHeight(500)
                            ->automaticallyResizeImagesToWidth(500)
                            ->imageEditorEmptyFillColor('transparent')
                            ->maxFiles(1)
                            ->maxParallelUploads(1)
                            ->columnSpanFull()
                            ->alignCenter(),
                        TextInput::make('name')
                            ->label(__('models.students.name'))
                            ->required(),
                        Select::make('gender')
                            ->label(__('models.students.gender'))
                            ->options(GenderEnum::class)
                            ->native(false)
                            ->required(),
                        Select::make('identity_type')
                            ->label(__('models.students.identity_type'))
                            ->options(StudentIdentityTypeEnum::class)
                            ->native(false)
                            ->required(),
                        TextInput::make('identity_no')
                            ->label(__('models.students.identity_no')),
                    ]),
            ]);
    }
}
