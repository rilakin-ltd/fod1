<?php

namespace App\Enums;

enum SellerMemberRole: string
{
    case Manager = 'manager';
    case Editor = 'editor';

    public function label(): string
    {
        return match ($this) {
            self::Manager => 'Manager',
            self::Editor => 'Editor',
        };
    }

    public function canManageBranding(): bool
    {
        return true;
    }

    public function canManageListings(): bool
    {
        return true;
    }

    public function canManageTeam(): bool
    {
        return false;
    }

    /**
     * @return list<string>
     */
    public static function inviteOptions(): array
    {
        return array_map(fn (self $role) => $role->value, self::cases());
    }
}