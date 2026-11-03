<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = ['assigned_at' => 'datetime'];

    public const STATUSES = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

    // Admin-editable status list (Site Setting > Order Status); falls back to defaults.
    public static function statuses(): array
    {
        $custom = json_decode((string) Setting::get('order_statuses'), true);
        if (is_array($custom) && $custom !== []) {
            return array_values(array_filter(array_map(
                fn ($s) => strtolower(trim((string) $s)),
                $custom
            )));
        }

        return self::STATUSES;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(OrderComment::class)->latest();
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'confirmed' => 'info',
            'processing' => 'primary',
            'shipped' => 'purple',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    public static function generateInvoiceNo(): string
    {
        do {
            $no = (string) random_int(10000, 99999);
        } while (static::where('invoice_no', $no)->exists());

        return $no;
    }
}
