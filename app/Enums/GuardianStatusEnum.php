<?php

namespace App\Enums;

enum GuardianStatusEnum: string
{
    case ACTIVE = 'active';
    case SUSPENDED = 'suspended';
    case PENDING_REGISTRATION = 'pending_registration';
}
