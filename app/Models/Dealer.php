<?php

namespace App\Models;

use App\Support\BdLocations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A shop that stocks SF Enterprise batteries, listed on the public "Find a Dealer" page. */
class Dealer extends Model
{
    /** The 64 districts, offered as suggestions so the same district is always spelled the same way. */
    public const DISTRICTS = [
        'Bagerhat', 'Bandarban', 'Barguna', 'Barishal', 'Bhola', 'Bogura', 'Brahmanbaria', 'Chandpur', 'Chapai Nawabganj', 'Chattogram',
        'Chuadanga', "Cox's Bazar", 'Cumilla', 'Dhaka', 'Dinajpur', 'Faridpur', 'Feni', 'Gaibandha', 'Gazipur', 'Gopalganj',
        'Habiganj', 'Jamalpur', 'Jashore', 'Jhalokati', 'Jhenaidah', 'Joypurhat', 'Khagrachhari', 'Khulna', 'Kishoreganj', 'Kurigram',
        'Kushtia', 'Lakshmipur', 'Lalmonirhat', 'Madaripur', 'Magura', 'Manikganj', 'Meherpur', 'Moulvibazar', 'Munshiganj', 'Mymensingh',
        'Naogaon', 'Narail', 'Narayanganj', 'Narsingdi', 'Natore', 'Netrokona', 'Nilphamari', 'Noakhali', 'Pabna', 'Panchagarh',
        'Patuakhali', 'Pirojpur', 'Rajbari', 'Rajshahi', 'Rangamati', 'Rangpur', 'Satkhira', 'Shariatpur', 'Sherpur', 'Sirajganj',
        'Sunamganj', 'Sylhet', 'Tangail', 'Thakurgaon',
    ];

    protected $fillable = [
        'shop_name', 'contact_name', 'phone', 'phone_alt', 'district', 'thana', 'area',
        'address', 'map_url', 'brands', 'is_active', 'sort_order',
    ];

    protected $hidden = ['keywords'];

    protected $casts = ['is_active' => 'boolean'];

    protected static function booted(): void
    {
        // Bangla names and other spellings of the district and thana, so either language finds the shop.
        static::saving(fn (self $dealer) => $dealer->keywords = BdLocations::keywords($dealer->district, $dealer->thana));
    }

    /** Matches shop, contact, place or address, in English or Bangla. */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        $folded = BdLocations::normalize($term);
        // A place typed in Bangla or another spelling ("সাভার", "Valuka") also searches its English names,
        // so shops whose address mentions the place are found even when their thana is not set.
        $places = collect(BdLocations::match($term));
        $names = $places->pluck('names')->flatten()->unique()->values();

        return $query->where(function ($w) use ($term, $folded, $places, $names) {
            $w->where('shop_name', 'like', "%{$term}%")
                ->orWhere('contact_name', 'like', "%{$term}%")
                ->orWhere('district', 'like', "%{$term}%")
                ->orWhere('thana', 'like', "%{$term}%")
                ->orWhere('area', 'like', "%{$term}%")
                ->orWhere('address', 'like', "%{$term}%")
                ->orWhere('keywords', 'like', "%{$folded}%");

            foreach ($places as $place) {
                $place['thana']
                    ? $w->orWhere(fn ($p) => $p->where('district', $place['district'])->where('thana', $place['thana']))
                    : $w->orWhere('district', $place['district']);
            }
            foreach ($names as $name) {
                $w->orWhere('area', 'like', "%{$name}%")->orWhere('address', 'like', "%{$name}%");
            }
        });
    }

    /** "Mymensingh, Bhaluka" for cards: district, then thana (or the area when no thana is set). */
    public function placeLabel(): string
    {
        return implode(', ', array_filter([$this->district, $this->thana ?: $this->area]));
    }

    public function scopeListed(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('district')->orderBy('sort_order')->orderBy('shop_name');
    }

    public function telLink(?string $number = null): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', $number ?? $this->phone);
    }

    /** The saved map link, or a Google Maps search for the address. */
    public function mapLink(): string
    {
        return $this->map_url ?: 'https://www.google.com/maps/search/?api=1&query='
            .urlencode(implode(', ', array_filter([$this->shop_name, $this->address, $this->area, $this->district])));
    }
}
