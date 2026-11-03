<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $guarded = [];

    /**
     * Storefront collections: url slug => [flag column, title, blurb, hero title ("white|highlight"), banner, icon].
     */
    public const COLLECTIONS = [
        'flash-sale' => ['is_flash_sale', 'Flash Sale', 'Short-run prices on selected batteries while stock lasts.', 'Flash Sale|Limited stock', 'images/sf/products/pollo-supreme-hpd-200t.jpg', 'flame'],
        'new-arrivals' => ['is_new_arrival', 'New Arrivals', 'The latest Pollo Supreme and Nexcell models in stock.', 'New in|stock', 'images/sf/products/pollo-supreme-ptb-250.jpg', 'sparkles'],
        'best-sellers' => ['is_best_seller', 'Best Sellers', 'The batteries our customers and dealers order most.', 'Most|ordered', 'images/sf/products/pollo-supreme-hpd-100.jpg', 'trending'],
        'premium' => ['is_premium', 'Long Warranty', 'Tubular and heavy duty models with our longest warranties.', 'Longest|warranty', 'images/sf/products/pollo-supreme-ptb-250.jpg', 'shield'],
        'deals' => ['is_hot_deal', 'Offers', 'Batteries with the biggest savings this week.', 'This week|offers', 'images/sf/products/pollo-supreme-ns60l.jpg', 'tag'],
        'imported' => ['is_imported', 'Imported', 'Imported battery models.', 'Imported|models', 'images/sf/products/nexcell-hpd-225t.jpg', 'globe'],
        'made-in-bangladesh' => ['is_made_in_bd', 'Made in Bangladesh', 'Batteries made in Bangladesh.', 'Made in|Bangladesh', 'images/sf/products/pollo-supreme-hpd-165.jpg', 'flag'],
        'wholesale' => ['is_wholesale', 'Dealer Price', 'Original invoice prices for our dealers, shops, garages and installers. Call us to order at these prices.', 'Dealer|price','images/sf/products/pollo-supreme-psb-27.jpg', 'package'],
        'gift-ideas' => ['is_gift_idea', 'Gift Ideas', 'Selected batteries.', 'Selected|batteries', 'images/sf/products/pollo-supreme-hpd-100.jpg', 'gift'],
    ];

    public const FLAGS = [
        'is_featured' => 'Featured (homepage)', 'is_flash_sale' => 'Flash Sale', 'is_new_arrival' => 'New Arrival',
        'is_best_seller' => 'Best Seller', 'is_premium' => 'Premium', 'is_hot_deal' => 'Deals & Offers',
        'is_wholesale' => 'Wholesale', 'is_imported' => 'Imported', 'is_made_in_bd' => 'Made in Bangladesh',
        'is_gift_idea' => 'Gift Idea',
    ];

    public const BADGE_COLORS = [
        'hot' => '#e53935', 'sale' => '#e53935', 'on sale' => '#e53935', 'best seller' => '#1f5fd1',
        'new' => '#16a34a', 'premium' => '#1f5fd1', 'luxury' => '#7c3aed', 'trending' => '#f97316',
        'exclusive' => '#0d9488', 'limited' => '#db2777',
    ];

    protected $casts = [
        'is_hot_deal' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_flash_sale' => 'boolean',
        'is_new_arrival' => 'boolean',
        'is_best_seller' => 'boolean',
        'is_premium' => 'boolean',
        'is_wholesale' => 'boolean',
        'is_imported' => 'boolean',
        'is_made_in_bd' => 'boolean',
        'is_gift_idea' => 'boolean',
        'colors' => 'array',
        'sizes' => 'array',
        'regular_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'dealer_price' => 'decimal:2',
        'dry_charged' => 'boolean',
        'weight_kg' => 'decimal:1',
        'exchange_discount' => 'decimal:2',
        'acid_fill_price' => 'decimal:2',
        'install_price' => 'decimal:2',
    ];

    /** Suggestions for the admin "Technology" field. */
    public const TECHNOLOGIES = ['Tubular', 'Tall Tubular', 'Flat Plate', 'Deep Cycle', 'Lead Acid', 'Powder', 'SMF / VRLA', 'Lithium'];

    /**
     * Priced service options a buyer can add to a battery: key => [price column, label, note, sign].
     * Exchange lowers the price; filling and installation add to it.
     */
    public const SERVICE_OPTIONS = [
        'exchange' => ['exchange_discount', 'Exchange my old battery', 'Hand over an old battery of similar size at delivery.', -1],
        'fill' => ['acid_fill_price', 'With electrolyte', 'Filled with electrolyte and charged, ready to use on arrival.', 1],
        'install' => ['install_price', 'Technician / installation', 'Our technician fits it to your IPS or vehicle and checks the connection.', 1],
    ];

    /** Options this product offers: key => [label, note, signed amount]. An option with no price set is not offered. */
    public function serviceOptions(): array
    {
        $out = [];
        foreach (self::SERVICE_OPTIONS as $key => [$column, $label, $note, $sign]) {
            if ($this->{$column} === null) {
                continue;
            }
            $out[$key] = [$label, $note, $sign * (float) $this->{$column}];
        }

        return $out;
    }

    /** Unit price with the chosen options; unknown keys are ignored, never below zero. */
    public function priceWithOptions(array $keys): float
    {
        $offered = $this->serviceOptions();
        $extra = array_sum(array_map(fn ($k) => $offered[$k][2] ?? 0, $keys));

        return max(0, $this->price + $extra);
    }

    /** "12V 200Ah", "Tubular", "24 months" for cards; falls back to the subtitle parts. */
    public function getSpecChipsAttribute(): array
    {
        $chips = array_values(array_filter([
            trim(($this->voltage ? $this->voltage.'V ' : '').($this->capacity_ah ? $this->capacity_ah.'Ah' : '')),
            $this->technology,
            $this->warranty_months ? $this->warranty_months.' months warranty' : null,
        ]));

        return $chips ?: array_values(array_filter(array_map('trim', explode('|', (string) $this->subtitle))));
    }

    /** Label => value rows for the specification table; empty values are left out. */
    public function specRows(): array
    {
        $dims = $this->length_mm && $this->width_mm && $this->height_mm
            ? $this->length_mm.' x '.$this->width_mm.' x '.$this->height_mm.' mm (L x W x H)' : null;

        return array_filter([
            'Brand' => $this->brand,
            'Model' => $this->name,
            'Voltage' => $this->voltage ? $this->voltage.' V' : null,
            'Capacity' => $this->capacity_ah ? $this->capacity_ah.' Ah' : null,
            'Plates' => $this->plates ? $this->plates.' plates' : null,
            'Technology' => $this->technology,
            'Supplied as' => $this->dry_charged ? 'Dry charged (electrolyte filled before use)' : null,
            'Electrolyte' => $this->acid_fill_price !== null ? 'Optional, +'.bdt($this->acid_fill_price).' filled and charged' : null,
            'Cold cranking amps' => $this->cca ? $this->cca.' CCA' : null,
            'Terminal layout' => $this->terminal_layout,
            'Size' => $dims,
            'Weight' => $this->weight_kg ? rtrim(rtrim((string) $this->weight_kg, '0'), '.').' kg' : null,
            'Recommended for' => $this->recommended_for,
            'Warranty' => $this->warranty_months ? $this->warranty_months.' months' : null,
        ], fn ($v) => $v !== null && $v !== '');
    }

    /** Other capacities of the same series, smallest first, this product included. */
    public function seriesVariants()
    {
        if (! $this->series) {
            return collect();
        }

        return static::where('is_active', true)->where('series', $this->series)
            ->with('category:id,slug')
            ->orderBy('capacity_ah')->orderBy('id')
            ->get(['id', 'category_id', 'name', 'slug', 'series', 'capacity_ah', 'plates', 'technology', 'regular_price', 'sale_price', 'stock']);
    }

    /**
     * Label for the capacity switch, as the client sells each type: vehicle batteries by plate count
     * (with Ah under it), solar batteries by their 10 hour rating, IPS batteries by Ah alone.
     *
     * @return array{0: string, 1: ?string} main label, optional second line
     */
    public function variantLabel(): array
    {
        $ah = $this->capacity_ah ? $this->capacity_ah.'Ah' : null;

        if ($this->plates && in_array($this->category?->slug, ['car-jeep-battery', 'heavy-vehicle-battery'], true)) {
            return [$this->plates.' Plate', $ah];
        }
        if ($ah && str_contains((string) $this->series, 'Solar')) {
            return [$ah.'@10H', null];
        }

        return [$ah ?? $this->name, null];
    }

    /** Active products with their rating preloaded, for storefront grids. */
    public function scopeListed($query)
    {
        return $query->where('is_active', true)->withAvg('approvedReviews', 'rating')->with(['images', 'category']);
    }

    public function getBadgeColorAttribute(): string
    {
        return self::BADGE_COLORS[strtolower((string) $this->badge)] ?? '#0b1f3a';
    }

    /** Average approved rating; uses withAvg() result when the query loaded it. */
    public function getRatingAttribute(): float
    {
        $avg = $this->attributes['approved_reviews_avg_rating'] ?? $this->approvedReviews()->avg('rating');

        return round((float) $avg, 1);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Cover image first, then the gallery — used by the product page slider. */
    public function galleryUrls(): array
    {
        $urls = [$this->image_url];

        foreach ($this->images as $img) {
            $urls[] = asset($img->path);
        }

        return array_values(array_unique($urls));
    }

    /** Second photo for the card flip; null when the product has only a cover image. */
    public function getBackImageUrlAttribute(): ?string
    {
        $first = $this->images->first(fn ($img) => asset($img->path) !== $this->image_url);

        return $first ? asset($first->path) : null;
    }

    /**
     * The product video as an embeddable source:
     * ['type' => 'youtube'|'vimeo'|'file', 'src' => player/file URL, 'thumb' => preview image].
     */
    public function getVideoAttribute(): ?array
    {
        $url = trim((string) $this->video_url);
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return [
                'type' => 'youtube',
                'src' => 'https://www.youtube-nocookie.com/embed/'.$m[1].'?rel=0&modestbranding=1&playsinline=1',
                'thumb' => 'https://i.ytimg.com/vi/'.$m[1].'/hqdefault.jpg',
            ];
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return ['type' => 'vimeo', 'src' => 'https://player.vimeo.com/video/'.$m[1], 'thumb' => $this->image_url];
        }

        if (preg_match('~\.(mp4|webm|ogg)(\?.*)?$~i', $url)) {
            return ['type' => 'file', 'src' => str_starts_with($url, 'http') ? $url : asset($url), 'thumb' => $this->image_url];
        }

        return null;
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function getPriceAttribute(): float
    {
        return (float) ($this->sale_price ?? $this->regular_price);
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->sale_price && $this->regular_price > 0 && $this->sale_price < $this->regular_price) {
            return (int) round((($this->regular_price - $this->sale_price) / $this->regular_price) * 100);
        }

        return 0;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset($this->image) : asset('images/placeholder.svg');
    }
}
