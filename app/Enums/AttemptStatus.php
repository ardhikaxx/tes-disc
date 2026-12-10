<?php

namespace App\Enums;

enum AttemptStatus: string
{
    case InProgress = 'IN_PROGRESS';
    case Submitted = 'SUBMITTED';
    case Completed = 'COMPLETED';

    public function label(): string
    {
        return match ($this) {
            self::InProgress => 'Sedang Berlangsung',
            self::Submitted => 'Dikirim',
            self::Completed => 'Selesai',
        };
    }
}
