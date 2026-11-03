<?php

namespace App\Enums;

enum ApplicationType: string
{
    /** Full application form for a published job circular. */
    case JobForm = 'job_form';
    /** Short "drop your CV" form, not tied to a circular. */
    case CvDrop = 'cv_drop';

    public function label(): string
    {
        return $this === self::JobForm ? 'Job application' : 'CV drop';
    }
}
