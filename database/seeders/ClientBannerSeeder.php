<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Client banners (2026-10-24): the three designed banners, converted to 1920 x 766 WebP, replace the
 * generated ones. Matched by link so it is safe to re-run; the old JPG files stay on disk.
 *
 *   php artisan db:seed --class=ClientBannerSeeder
 */
class ClientBannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            '/category/ips-inverter-battery' => ['sf-banner-1.webp', 'Power through|every outage', 'Reliable IPS and inverter batteries to keep your home and business running.'],
            // v2 (2026-10-28): bolder model names with N100Z added and the car made clearer, as the client asked.
            '/category/car-jeep-battery' => ['sf-banner-2-v2.jpg', 'Start strong|drive confidently', 'Pollo Supreme car batteries: NS60L, NS70, NX 120-7 and N100Z.'],
            '/category/easy-bike-battery' => ['sf-banner-3.webp', 'Power every ride|go further', 'Nexcell auto rickshaw and easy bike batteries for everyday journeys.'],
        ];

        $order = 0;
        foreach ($banners as $link => [$file, $title, $subtitle]) {
            Slider::updateOrCreate(['link' => $link], [
                'image' => 'images/sf/banners/'.$file,
                'title' => $title,
                'subtitle' => $subtitle,
                'sort_order' => $order++,
                'is_active' => true,
            ]);
        }
    }
}
