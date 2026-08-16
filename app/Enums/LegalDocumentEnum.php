<?php

namespace App\Enums;

use App\Filament\Resources\LegalDocuments\LegalDocumentResource;
use Filament\Facades\Filament;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

enum LegalDocumentEnum: string implements HasLabel
{
    case TERMS_FOR_PROVIDER = 'terms_for_providers';
    case TERMS_FOR_USERS = 'terms_for_users';
    case PRIVACY_POLICY = 'privacy_policy';
    case COOKIE_POLICY = 'cookie_policy';
    case ACCEPTABLE_USE_POLICY = 'acceptable_use_policy';
    case DATA_PROCESSING_AGREEMENT = 'data_processing_agreement';
    case SERVICE_LEVEL_AGREEMENT = 'service_level_agreement';
    case COPYRIGHT_POLICY = 'copyright_policy';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::TERMS_FOR_PROVIDER => 'Terms for Providers',
            self::TERMS_FOR_USERS => 'Terms for Users',
            self::PRIVACY_POLICY => 'Privacy Policy',
            self::COOKIE_POLICY => 'Cookie Policy',
            self::ACCEPTABLE_USE_POLICY => 'Acceptable Use Policy (AUP)',
            self::DATA_PROCESSING_AGREEMENT => 'Data Processing Agreement (DPA)',
            self::SERVICE_LEVEL_AGREEMENT => 'Service Level Agreement (SLA)',
            self::COPYRIGHT_POLICY => 'Copyright Policy',
        };
    }

    public function getLinkId(): string
    {
        return "{$this->value}_link";
    }

    public function getLink(): string|Htmlable|null
    {
        return new HtmlString("<a href='{$this->getUrl()}' target='_blank'>{$this->getLabel()}</a>");
    }

    public function getUrl(): string
    {
        //TODO: Replace url with real url path
        return match ($this) {
            self::TERMS_FOR_PROVIDER => '/terms/provider',
            self::TERMS_FOR_USERS => '/terms/user',
            self::PRIVACY_POLICY => '/terms/policy',
            self::COOKIE_POLICY => '/terms/cookie',
            self::ACCEPTABLE_USE_POLICY => '/terms/use_policy',
            self::DATA_PROCESSING_AGREEMENT => '/terms/processing_agreement',
            self::SERVICE_LEVEL_AGREEMENT => '/terms/service_level',
            self::COPYRIGHT_POLICY => '/terms/copyright',
        };
    }
}
