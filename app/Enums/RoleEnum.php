<?php

namespace App\Enums;

enum RoleEnum: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case PROVIDER = 'provider';
    case GUARDIAN = 'guardian';
}
