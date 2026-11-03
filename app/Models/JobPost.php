<?php

namespace App\Models;

use App\Enums\EmploymentType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A job circular on the Careers page. */
class JobPost extends Model
{
    protected $fillable = [
        'title', 'slug', 'department', 'location', 'employment_type', 'vacancies', 'salary', 'experience',
        'deadline', 'summary', 'responsibilities', 'requirements', 'benefits', 'is_active',
    ];

    protected $casts = ['employment_type' => EmploymentType::class, 'deadline' => 'date', 'is_active' => 'boolean'];

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /** Active circulars whose deadline has not passed, closest deadline first. */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', today()))
            ->orderByRaw('deadline is null')->orderBy('deadline')->orderByDesc('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isOpen(): bool
    {
        return $this->is_active && ($this->deadline === null || $this->deadline->gte(today()));
    }

    /** Text block as list items: one per non-empty line. */
    public function lines(string $field): array
    {
        // /u matters: without it \R also matches byte 0x85, which sits inside many Bangla letters.
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $this->{$field}))));
    }
}
