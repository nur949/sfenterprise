<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Enums\ApplicationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A job application or dropped CV. The CV file lives on the private disk. */
class JobApplication extends Model
{
    protected $fillable = [
        'job_post_id', 'type', 'position', 'name', 'phone', 'email', 'date_of_birth', 'gender', 'address',
        'education', 'institution', 'experience_years', 'current_company', 'expected_salary', 'message',
        'cv_path', 'cv_name', 'status', 'mailed_at', 'ip',
    ];

    protected $hidden = ['cv_path', 'ip'];

    protected $casts = [
        'type' => ApplicationType::class,
        'status' => ApplicationStatus::class,
        'date_of_birth' => 'date',
        'mailed_at' => 'datetime',
    ];

    public const EDUCATION = ['SSC', 'HSC', 'Diploma', 'Bachelor', 'Masters', 'Other'];

    public const GENDERS = ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'];

    public function jobPost(): BelongsTo
    {
        return $this->belongsTo(JobPost::class);
    }
}
