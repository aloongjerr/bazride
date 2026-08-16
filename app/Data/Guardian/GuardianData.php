<?php

namespace App\Data\Guardian;

use App\Enums\GuardianStatusEnum;
use App\Enums\RouteStatusEnum;
use App\Models\Guardian;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;

class GuardianData
{
    public static function prepareForCreate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();

        return [
            'user_id' => $data['user_id'] ?? $user->getKey(),
            'pending_user' => $data['pending_user'] ?? null,
            'address' => $data['address'] ?? null,
            'postcode' => $data['postcode'],
            'city' => $data['city'],
            'state' => $data['state'],
            'phone' => $data['phone'] ?? null,
            'created_by_id' => $data['created_by_id'],
            'tnc_accepted' => $data['tnc_accepted'] ?? false,
            'legal_document_id' => $data['legal_document_id'] ?? null,
            'status' => $data['status'] ?? GuardianStatusEnum::ACTIVE,
            'invited_at' => $data['invited_at'] ?? null,
            'registered_at' => $data['registered_at'] ?? null,
        ];
    }

    public static function prepareForUpdate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();

        return [
            'user_id' => $data['user_id'] ?? $user->getKey(),
            'pending_user' => $data['pending_user'] ?? null,
            'address' => $data['address'] ?? null,
            'postcode' => $data['postcode'],
            'city' => $data['city'],
            'state' => $data['state'],
            'phone' => $data['phone'] ?? null,
            'tnc_accepted' => $data['tnc_accepted'] ?? null,
            'legal_document_id' => $data['legal_document_id'] ?? null,
            'invited_at' => $data['invited_at'] ?? null,
            'registered_at' => $data['registered_at'] ?? null,
            'status' => $data['status'] ?? GuardianStatusEnum::ACTIVE,
        ];
    }
}
