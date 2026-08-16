<?php

namespace App\Traits\Route;

use App\Facades\Bazride;
use Filament\Forms\Components\TextInput;

trait HasRouteForm
{
    public static function configureFeeComponent(TextInput $input, string $label): TextInput
    {

        $input->label($label)
            ->validationAttribute($label)
            ->placeholder('0.00')
            ->prefix(Bazride::getCurrency())
            ->numeric()
            ->inputMode('decimal')
            ->trim()
            ->stripCharacters(',');

        return $input;
    }
}
