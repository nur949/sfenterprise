<?php

namespace App\Models;

use App\Enums\DealerApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** An online request to become a dealer. Photo, trade licence and NID live on the private disk. */
class DealerApplication extends Model
{
    /** Uploaded documents: column => label. */
    public const FILES = [
        'photo_path' => 'Photo',
        'trade_license_path' => 'Trade licence',
        'nid_path' => 'NID',
    ];

    protected $fillable = [
        'business_name', 'business_address', 'owner_name', 'phone', 'other_brands',
        'bank_name', 'bank_branch', 'account_name', 'account_number', 'routing_number',
        'photo_path', 'trade_license_path', 'nid_path', 'has_nearby_dealer', 'nearby_dealer_location', 'experience',
        'nominee1_name', 'nominee1_phone', 'nominee1_address', 'nominee2_name', 'nominee2_phone', 'nominee2_address',
        'status', 'mailed_at', 'ip',
    ];

    protected $hidden = ['account_number', 'photo_path', 'trade_license_path', 'nid_path', 'ip'];

    protected $casts = [
        'account_number' => 'encrypted',
        'has_nearby_dealer' => 'boolean',
        'status' => DealerApplicationStatus::class,
        'mailed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::deleted(function (self $application) {
            Storage::disk('local')->delete(array_filter(array_map(fn ($column) => $application->{$column}, array_keys(self::FILES))));
        });
    }

    /** @return array<int, array{name:string, phone:string, address:string}> */
    public function nominees(): array
    {
        return [
            ['name' => $this->nominee1_name, 'phone' => $this->nominee1_phone, 'address' => $this->nominee1_address],
            ['name' => $this->nominee2_name, 'phone' => $this->nominee2_phone, 'address' => $this->nominee2_address],
        ];
    }

    public function isImage(string $column): bool
    {
        return in_array(strtolower(pathinfo((string) $this->{$column}, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
    }
}
