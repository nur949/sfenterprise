<?php

namespace App\Enums;

enum DealerApplicationStatus: string
{
    case New = 'new';
    case Reviewed = 'reviewed';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    /** Tabler badge colour for the admin list. */
    public function color(): string
    {
        return match ($this) {
            self::New => 'blue',
            self::Reviewed => 'secondary',
            self::Approved => 'green',
            self::Rejected => 'red',
        };
    }
}
