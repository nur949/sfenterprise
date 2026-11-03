<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'new';
    case Reviewed = 'reviewed';
    case Shortlisted = 'shortlisted';
    case Rejected = 'rejected';
    case Hired = 'hired';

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
            self::Shortlisted => 'yellow',
            self::Rejected => 'red',
            self::Hired => 'green',
        };
    }
}
