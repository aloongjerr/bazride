<?php

namespace App\Traits\Location;

use App\Filament\Schemas\Components\PostcodeFieldSet;
use App\Models\Location;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;

trait HasLocationForm
{
    public static function getLocationSelectOptions(int $limit = 20): array
    {
        return static::getLocationSelectQuery($limit)
            ->get()
            ->pluck('option_label', 'id')->all();
    }

    public static function getLocationSelectQuery($limit = 20): Builder
    {
        return Location::query()
            ->limit($limit);
    }

    public static function getLocationCreateOptionForm(): array
    {
        return [
            static::getLocationNameField(),
            static::getLocationPostcodeSetField()
        ];
    }

    public static function getLocationNameField(): TextInput
    {
        return TextInput::make('name')
            ->label('models.locations.name')
            ->translateLabel()
            ->placeholder(__('models.locations.form.name.placeholder'))
            ->required();
    }

    public static function getLocationPostcodeSetField(): PostcodeFieldSet
    {
        return PostcodeFieldSet::make()
            ->label('models.locations.label')
            ->translateLabel()
            ->markAsRequired();
    }
}
