<?php

namespace App\Filament\Provider\Resources\RouteSchedules\Tables;

use App\Data\Route\RouteScheduleData;
use App\Enums\RouteScheduleStatusEnum;
use App\Enums\VehicleStatusEnum;
use App\Filament\Actions\ManageAction;
use App\Filament\Actions\StatusToggleAction;
use App\Filament\Actions\TableActionGroup;
use App\Filament\Provider\Resources\RouteSchedules\RouteScheduleResource;
use App\Models\RouteSchedule;
use App\Models\Vehicle;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Tapp\FilamentProgressBarColumn\Tables\Columns\ProgressBarColumn;

class RouteScheduleTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Split::make([
                    IconColumn::make('status')
                        ->grow(false),
                    Stack::make([

                        TextColumn::make('name')
                            ->weight(FontWeight::Bold),
                        TextColumn::make('vehicle.plate_no')
                            ->getStateUsing(fn(RouteSchedule $record) => new HtmlString($record->vehicle->option_label)),

                    ]),

                    TextColumn::make('session')
                        ->color('gray')
                        ->grow(false),
                ])
                    ->from('sm'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(RouteScheduleStatusEnum::class)
                    ->native(false),
            ])
            ->recordActions([
                TableActionGroup::make([
                    ManageAction::make()
                        ->url(fn(RouteSchedule $record) => RouteScheduleResource::getUrl('manage', ['record' => $record])),
                    StatusToggleAction::make()
                    ->visible(fn(RouteSchedule $record) => $record->routes->isNotEmpty()),
                    ActionGroup::make([
                        ViewAction::make(),
                        EditAction::make()
                            ->mutateDataUsing(fn(array $data) => RouteScheduleData::prepareForUpdate($data)),
                    ])->dropdown(false),
                    ActionGroup::make([
                        StatusToggleAction::make()
                            ->archive()
                            ->visible(fn(RouteSchedule $record) => $record->status === RouteScheduleStatusEnum::ACTIVE),
                        DeleteAction::make()
                    ])->dropdown(false),
                ]),

            ])
            ->toolbarActions([
//                BulkActionGroup::make([
//                    DeleteBulkAction::make(),
//                ]),
            ])
            ->groups([
                Group::make('session')
            ])
            ->recordAction(null)
            ->modifyQueryUsing(fn(Builder $query) => $query->ownedByProvider())
            ->extraAttributes([
                'class' => 'index-table'
            ]);
    }
}
