<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Client photos (2026-10-25) for the home "Batteries by Use" panels, saved as 700 x 1000 WebP.
 * They become the category images, replacing the seeded Wikimedia panels. Safe to re-run.
 *
 *   php artisan db:seed --class=ClientUseImageSeeder
 */
class ClientUseImageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['auto-rickshaw-battery', 'car-jeep-battery', 'easy-bike-battery', 'ips-inverter-battery', 'solar-battery'] as $slug) {
            $path = "images/sf/use/{$slug}-client.webp";
            if (is_file(public_path($path))) {
                Category::where('slug', $slug)->update(['image' => $path]);
            }
        }
    }
}
