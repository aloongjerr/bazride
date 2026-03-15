<?php

namespace App\Filament\Provider\Resources\Routes\Tables;

use App\Models\Route;
use App\Models\User;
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
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Tapp\FilamentProgressBarColumn\Tables\Columns\ProgressBarColumn;

class RoutesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Stack::make([
                        Split::make([
                            TextColumn::make('destination.name')
                                ->grow(false)
                                ->weight(FontWeight::Bold)
                                ->color('primary')
                                ->icon(Heroicon::OutlinedArrowsRightLeft)
                                ->iconPosition(IconPosition::After),
                            TextColumn::make('fetch_area.name')
                                ->grow(false)
                                ->color('gray'),
                            Split::make([
                                TextColumn::make('pickup_time')
                                    ->grow(false)
                                    ->icon('mdi-timer-marker-outline')
                                    ->color('gray'),
                                TextColumn::make('capacity')
                                    ->icon('mdi-seat')
                                    ->color('gray'),
                            ]),
                        ])
                            ->from('md'),
                        Split::make([
                            TextColumn::make('fee_structure')
                                ->getStateUsing(function (Route $record) {
                                    return collect($record->fee_structure)->map(function ($fee) {
                                        $fee['display'] = "RM{$fee['rate']}";
                                        return $fee;
                                    })->implode('display', ' / ');
                                })
                                ->weight(FontWeight::SemiBold)
                                ->grow(false),
                            ProgressBarColumn::make('capacity')
                                ->maxValue(fn(Route $route) => $route->capacity)
                                ->lowThreshold(fn(Route $route) => floor($route->capacity / 4))
                                ->dangerLabel(fn($state) => __('models.routes.table.capacity_progress_bar.empty'))
                                ->warningLabel(fn($state) => __('models.routes.table.capacity_progress_bar.low', ['count' => $state]))
                                ->successLabel(fn($state) => __('models.routes.table.capacity_progress_bar.high', ['count' => $state])),
                        ])
                        ->from('md')
                    ]),

                ])
                    ->from('md'),


            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                /** @var User $user */
                $user = Filament::auth()->user();
                return $query->where('provider_id', $user->provider->getKey());
            })
            ->reorderable('sort');
    }
}
