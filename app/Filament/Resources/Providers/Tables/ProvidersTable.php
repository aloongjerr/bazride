<?php

namespace App\Filament\Resources\Providers\Tables;

use App\Models\Provider;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class ProvidersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Stack::make([
                        static::getBusinessNameColumn(),
                        static::getSsmColumn(),
                    ]),
                    Stack::make([
                        static::getCityColumn(),
                        static::getStateColumn(),
                    ]),
                    Stack::make(static::getUserColumns()),
                ])
                ->from('sm'),
            ])
            ->groups([
                Group::make('state')
                    ->titlePrefixedWithLabel(false)
                    ->collapsible()
            ])
            ->deferLoading()
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function getBusinessNameColumn(): TextColumn
    {
        return TextColumn::make('business_name')
            ->label('models.providers.business_name')
            ->translateLabel()
            ->searchable()
            ->sortable();
    }

    protected static function getSsmColumn(): TextColumn
    {
        return TextColumn::make('ssm')
            ->label('models.providers.ssm')
            ->translateLabel()
            ->default(fn() => 'SSM: ' . __('general.not_applicable'))
            ->color('gray')
            ->searchable()
            ->sortable();
    }

    protected static function getUserColumns(): array
    {
        return [
            TextColumn::make('user.name')
                ->label('models.users.admin_name')
                ->translateLabel(),
            TextColumn::make('user.email')
                ->label('models.users.email')
                ->translateLabel()
                ->color('gray'),
        ];
    }

    protected static function getCityColumn(): TextColumn
    {
        return TextColumn::make('city')
            ->label('models.providers.city')
            ->translateLabel()
            ->searchable()
            ->sortable();
    }

    protected static function getStateColumn(): TextColumn
    {
        return TextColumn::make('state')
            ->label('models.providers.state')
            ->translateLabel()
            ->searchable()
            ->sortable();
    }
}
