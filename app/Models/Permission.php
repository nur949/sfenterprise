<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $guarded = [];

    public const MODULES = [
        'dashboard', 'orders', 'incomplete', 'products', 'categories', 'reviews',
        'landing', 'sliders', 'coupons', 'customers', 'users', 'settings', 'reports',
        'callcenter', 'dealers', 'gallery', 'notices', 'careers',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }
}
