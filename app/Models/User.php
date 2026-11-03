<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_admin', 'role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function role(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Section access: super admins see everything; staff need a permission
    // in the module matching the admin route section.
    public function canSection(string $module): bool
    {
        if ($this->is_admin) {
            return true;
        }

        return $this->role ? $this->role->hasModule($module) : false;
    }

    public function canAccessAdmin(): bool
    {
        return $this->is_admin || $this->role_id !== null;
    }

    // Generic single-permission check: super admins bypass, staff need the
    // named permission on their role. Use for gating individual actions
    // (delete, print, status-change) rather than whole sections.
    public function hasPerm(string $name): bool
    {
        return $this->is_admin || ($this->role && $this->role->hasPermission($name));
    }

    // Call agents (callcenter module, no assign rights) only ever work their
    // own assigned orders — used to scope the order list and pending counts.
    public function isScopedCallAgent(): bool
    {
        return ! $this->is_admin
            && $this->role
            && $this->role->hasModule('callcenter')
            && ! $this->role->hasPermission('callcenter-assign');
    }

    // Where to land a staff user who can't see the dashboard — first section
    // their role actually has access to, in a sensible priority order.
    public function defaultAdminRoute(): string
    {
        $priority = [
            'orders' => 'admin.orders.index',
            'callcenter' => 'admin.call-center.index',
            'incomplete' => 'admin.incomplete.index',
            'products' => 'admin.products.index',
            'categories' => 'admin.categories.index',
            'reviews' => 'admin.reviews.index',
            'landing' => 'admin.landing.index',
            'sliders' => 'admin.sliders.index',
            'coupons' => 'admin.coupons.index',
            'dealers' => 'admin.dealers.index',
            'gallery' => 'admin.gallery.index',
            'notices' => 'admin.notices.index',
            'careers' => 'admin.applications.index',
            'customers' => 'admin.customers.index',
            'reports' => 'admin.reports',
            'users' => 'admin.users.index',
            'settings' => 'admin.settings',
        ];

        foreach ($priority as $module => $route) {
            if ($this->canSection($module)) {
                return $route;
            }
        }

        return 'admin.login';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }
}
