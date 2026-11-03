<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

/**
 * Photo Gallery (2026-10-26): the client's event and dealer visit photos, duplicates removed and a
 * sales invoice left out, from database/seeders/data/gallery.json (built by scripts/gallery/import.php).
 * Safe to re-run: matched by image path.
 *
 *   php artisan db:seed --class=GalleryPhotoSeeder
 */
class GalleryPhotoSeeder extends Seeder
{
    public function run(): void
    {
        $photos = json_decode(file_get_contents(database_path('seeders/data/gallery.json')), true);

        foreach ($photos as $i => $photo) {
            GalleryPhoto::updateOrCreate(['image' => $photo['image']], [
                'thumb' => $photo['thumb'],
                'width' => $photo['width'],
                'height' => $photo['height'],
                'hash' => $photo['hash'],
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
    }
}
