<?php

namespace App\Models;

use App\Support\ImageHash;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A photo on the public Photo Gallery page (events, dealer visits, the office). */
class GalleryPhoto extends Model
{
    /** Albums a photo can belong to: key => public label. */
    public const ALBUMS = ['gift' => 'Dealer gifts'];

    protected $fillable = ['image', 'thumb', 'caption', 'album', 'width', 'height', 'hash', 'sort_order', 'is_active'];

    protected $hidden = ['hash'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeListed(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('id');
    }

    /** The stored photo that shows the same picture as this hash, if any. */
    public static function findSamePicture(string $hash): ?self
    {
        return static::query()->get(['id', 'hash'])
            ->first(fn (self $photo) => ImageHash::distance($photo->hash, $hash) <= ImageHash::SAME_PICTURE);
    }
}
