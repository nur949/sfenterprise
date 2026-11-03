<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

/**
 * Dealer gifts (2026-10-27): the client asked to show the promotional gifts given in past days (wall clocks,
 * umbrellas, gift bags, T-shirts). These gallery photos, matched to the WhatsApp originals by image hash,
 * go into the "gift" album. Safe to re-run; captions set in the admin are kept.
 *
 *   php artisan db:seed --class=GiftPhotoSeeder
 */
class GiftPhotoSeeder extends Seeder
{
    private const PHOTOS = [
        3, 4, 5, 8, 12, 22, 28, 33, 34, 35, 36, 38, 40, 42, 43, 44, 45, 49, 50, 51,
        52, 54, 55, 57, 59, 63, 65, 67, 72, 73, 75, 76, 77, 78, 79, 80,
    ];

    public function run(): void
    {
        $images = array_map(fn (int $n) => sprintf('images/sf/gallery/sf-%03d.webp', $n), self::PHOTOS);

        GalleryPhoto::whereIn('image', $images)->update(['album' => 'gift']);
        GalleryPhoto::whereIn('image', $images)->whereNull('caption')->update(['caption' => 'Gift from SF Enterprise to a dealer']);
    }
}
