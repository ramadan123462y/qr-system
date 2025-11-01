<?php

namespace App\Enums;

enum RegistrationStatus: string
{
    case PENDING = 'pending';
    case REGISTERED = 'registered';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::REGISTERED => 'Registered',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::REGISTERED => 'success',
        };
    }
}
