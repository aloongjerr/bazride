<?php

namespace App\Filament\Provider\Resources\Routes\Tables;

use App\Enums\RouteStatusEnum;
use App\Facades\Bazride;
use App\Filament\Actions\StatusToggleAction;
use App\Filament\Actions\TableActionGroup;
use App\Models\Destination;
use App\Models\Route;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Schemas\Components\Text;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\IconSize;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Panel;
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

class RoutesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    IconColumn::make('status')
                        ->grow(false),
                    Stack::make([
                        TextColumn::make('location.name')
                            ->label(__('models.routes.location_id'))
                            ->formatStateUsing(fn(string $state) => str($state)->lower()->ucwords())
                            ->weight(FontWeight::Bold)
                            ->searchable()
                            ->sortable(),

                        TextColumn::make('destination.name')
                            ->label(__('models.routes.destination_id'))
                            ->description(fn(Route $record) => new HtmlString("<small>{$record->destination->getFormatedPostcodeLabel()}</small>"))
                            ->formatStateUsing(fn(string $state) => str($state)->lower()->ucwords())
                            ->weight(FontWeight::SemiBold)
                            ->searchable()
                            ->sortable()
                            ->color('gray')
                            ->icon('mdi-arrow-right-bottom-bold'),
                    ]),

                    Stack::make([
                        TextColumn::make('one_way_fee_amount')
                            ->default(__('models.routes.table.na'))
                            ->money(Bazride::getCurrency())
                            ->weight(FontWeight::Bold)
                            ->icon('mdi-arrow-right-bold')
                            ->grow(false)
                            ->color(fn($state) => $state === __('models.routes.table.na') ? 'warning' : 'white'),
                        TextColumn::make('round_trip_fee_amount')
                            ->money(Bazride::getCurrency())
                            ->weight(FontWeight::Bold)
                            ->icon('mdi-arrow-u-right-bottom-bold')
                            ->grow(false),
                    ])
                        ->grow(false),
                ])->from('md'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(RouteStatusEnum::class)
            ])
            ->recordActions([
                TableActionGroup::make([
                    StatusToggleAction::make(),
                    ActionGroup::make([
                        ViewAction::make(),
                        EditAction::make(),
                        DeleteAction::make()
                    ])
                        ->dropdown(false),

                ]),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                return $query->ownedByProvider();
            })
            ->groups([
                Group::make('Location.name')
                    ->label(__('models.routes.location_id'))
                    ->titlePrefixedWithLabel(false),
                Group::make('destination.name')
                    ->label(__('models.routes.destination_id'))
                    ->titlePrefixedWithLabel(false),
                Group::make('status')

            ])
            ->extraAttributes([
                'class' => 'index-table'
            ])
            ->recordUrl(null);
    }
}
