<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case TENANT = 'tenant';
    case ADMIN_TENANT = 'admin_tenant';
    case CARETAKER = 'caretaker';
    case OWNER = 'owner';

    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::TENANT => 'Tenant',
            self::ADMIN_TENANT => 'Admin Tenant',
            self::CARETAKER => 'Caretaker',
            self::OWNER => 'Owner',
        };
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this, [self::ADMIN, self::ADMIN_TENANT, self::OWNER]);
    }

    public function canManageMoveOuts(): bool
    {
        return in_array($this, [self::ADMIN, self::CARETAKER, self::OWNER]);
    }

    public function canSubmitMoveOut(): bool
    {
        return in_array($this, [self::TENANT, self::ADMIN_TENANT]);
    }
}
