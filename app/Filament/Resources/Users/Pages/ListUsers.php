<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'admin' => Tab::make('Admin')
                ->modifyQueryUsing(fn(Builder $query) => $query->admins()),
            'providers' => Tab::make(__('models.providers.label_plural'))
                ->modifyQueryUsing(fn(Builder $query) => $query->role('provider')),
            'guardians' => Tab::make(__('models.guardians.label_plural'))
                ->modifyQueryUsing(fn(Builder $query) => $query->role('guardian')),
        ];
    }
}
