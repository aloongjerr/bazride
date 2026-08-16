<?php

namespace App\Enums;

use App\Traits\Enums\HasEnumLabel;
use Filament\Facades\Filament;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum RouteSubscriptionStatusEnum: string implements HasLabel
{
    case GUARDIAN_DRAFT = 'guardian_draft';
    case PROVIDER_DRAFT = 'provider_draft';
    case PENDING_GUARDIAN_ACCEPTANCE = 'pending_guardian_acceptance';
    case PENDING_PROVIDER_ACCEPTANCE = 'pending_provider_acceptance';
    case NEGOTIATION_REQUESTED = 'negotiation_requested';
    case TRANSFERRED = 'transferred';
    case CANCELLED = 'cancelled';
    case TERMINATED = 'terminated';
    case ACTIVE = 'active';

    public function getLabel(): string|Htmlable|null
    {
        $caseName = str(self::class)->afterLast('\\')->value();

        $panel = Filament::getCurrentPanel()->getId();

        return match ($this) {
            self::NEGOTIATION_REQUESTED => __("enums.{$caseName}.{$panel}.{$this->value}"),
            default => __("enums.{$caseName}.{$this->value}")
        };
    }

    public static function getNegotiationRejectStatusOptions(): array
    {
        return [
            self::ACTIVE,
            self::CANCELLED
        ];
    }
}
