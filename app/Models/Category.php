<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function activeChildren(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }

    /** This category plus all active sub-categories, so a parent page lists its children's products too. */
    public function familyIds(): array
    {
        return array_merge([$this->id], $this->activeChildren()->pluck('id')->all());
    }

    /** Icon key for the storefront; sub-categories fall back to their parent's icon. */
    public function getIconKeyAttribute(): string
    {
        return $this->icon ?: ($this->parent?->icon ?: 'grid');
    }

    /** Top-level active categories with their active children, for menus. */
    public static function menu()
    {
        return static::whereNull('parent_id')->where('is_active', true)
            ->with('activeChildren')
            ->orderBy('sort_order')->orderBy('name')
            ->get();
    }
}
