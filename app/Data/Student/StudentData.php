<?php

namespace App\Data\Student;

use App\Enums\StudentStatusEnum;
use App\Models\User;
use Filament\Facades\Filament;

class StudentData
{
    public static function prepareForCreate(array $data): array
    {
        /**
         * @var User $user
         */
        $user = Filament::auth()->user();
        $guardian = $user->guardian;

        return [
            'guardian_id' => $data['guardian_id'] ?? $guardian->getKey(),
            'name' => $data['name'],
            'identity_type' => $data['identity_type'],
            'identity_no' => $data['identity_no'] ?? null,
            'gender' => $data['gender'],
            'status' => $data['status'] ?? StudentStatusEnum::ACTIVE,
        ];
    }

    public static function prepareForUpdate(array $data): array
    {
        return [
            'name' => $data['name'],
            'identity_type' => $data['identity_type'],
            'identity_no' => $data['identity_no'] ?? null,
            'gender' => $data['gender'],
            'status' => $data['status'],
        ];
    }
}
