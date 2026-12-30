<?php

namespace App\Enums;

enum DomainStatus: string
{
    case Active = 'active';
    case Expiring = 'expiring';
    case Expired = 'expired';
    case Pending = 'pending';

    public function label(): string
    {
        return match ($this) {
            self::Active => __('Active'),
            self::Expiring => __('Expiring soon'),
            self::Expired => __('Expired'),
            self::Pending => __('Pending'),
        };
    }

    /** Value of the original `status` column, kept for existing databases. */
    public function databaseValue(): string
    {
        return match ($this) {
            self::Active, self::Expiring => 'Ativo',
            self::Expired => 'Expirado',
            self::Pending => 'Pendente',
        };
    }
}
