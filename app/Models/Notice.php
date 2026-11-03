<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A notice on the public Notice Board. */
class Notice extends Model
{
    protected $fillable = ['title', 'slug', 'body', 'attachment', 'attachment_name', 'is_pinned', 'is_active', 'published_at'];

    protected $casts = ['is_pinned' => 'boolean', 'is_active' => 'boolean', 'published_at' => 'datetime'];

    /** Published notices, pinned first, newest first. */
    public function scopeListed(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderByDesc('is_pinned')->orderByDesc('published_at')->orderByDesc('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isPdf(): bool
    {
        return $this->attachment !== null && str_ends_with(strtolower($this->attachment), '.pdf');
    }

    /** Shown date: the publish date, or when it was created. */
    public function getDateAttribute()
    {
        return $this->published_at ?? $this->created_at;
    }
}
