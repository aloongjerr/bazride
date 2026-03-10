<?php

namespace App\Enums;

use BackedEnum;
use Exception;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

enum ProviderTypeEnum: string implements HasLabel, HasIcon, HasDescription
{
    case INDIVIDUAL = 'individual';
    case ORGANISATION = 'organisation';

    public function getLabel(): string
    {
        return match ($this) {
            self::INDIVIDUAL => 'Individual',
            self::ORGANISATION => 'Organisation',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::INDIVIDUAL => Heroicon::OutlinedUserCircle,
            self::ORGANISATION => Heroicon::OutlinedBuildingOffice,
        };
    }

    public function getDescription(): string|Htmlable|null
    {
        return match ($this) {
            self::INDIVIDUAL => new HtmlString("<strong>{$this->getLabel()}:</strong> " . __('pages.provider_information_register.form.type_explain.individual')),
            self::ORGANISATION => new HtmlString("<strong>{$this->getLabel()}:</strong> " . __('pages.provider_information_register.form.type_explain.organisation')),
        };
    }
}
