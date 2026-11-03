<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Category pictures sent by the client on 28 October 2026 (Generator, IPS Inverter, Solar), all as WebP.
 * The Heavy Vehicle picture moves from JPG to the same picture in WebP.
 * Pictures uploaded from the admin panel (uploads/...) are left alone. Safe to re-run.
 *
 *   php artisan db:seed --class=CategoryImagesSeeder
 */
class CategoryImagesSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'generator-battery' => 'images/sf/use/generator-battery-client.webp',
            // The Luminous picture shows an IPS machine, so it belongs to IPS Inverter; the battery category keeps its picture.
            'ips-inverter' => 'images/sf/use/ips-inverter-client.webp',
            'ips-inverter-battery' => 'images/sf/use/ips-inverter-battery-client.webp',
            'solar-battery' => 'images/sf/use/solar-battery-client-v2.webp',
            'heavy-vehicle-battery' => 'images/sf/use/heavy-vehicle-battery-client-v2.webp',
        ];

        foreach ($images as $slug => $image) {
            Category::where('slug', $slug)
                ->where(fn ($q) => $q->whereNull('image')->orWhere('image', 'not like', 'uploads/%'))
                ->update(['image' => $image]);
        }
    }
}
