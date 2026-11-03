<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Rickshaw and easy bike additions (2026-10-20): China Power Man 6-DM-120AH, the wider category name
 * and the usage images. Safe to re-run: updates by slug and only adds gallery images that are missing.
 * The price and service amounts are starting values for the client to correct from the admin.
 *
 *   php artisan db:seed --class=RickshawBatterySeeder
 */
class RickshawBatterySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Category::where('slug', 'easy-bike-battery')->update(['name' => 'Easy Bike Battery']);
            // Battery (cycle) rickshaws get their own tab and picture on the home page.
            $category = Category::updateOrCreate(['slug' => 'auto-rickshaw-battery'], [
                'name' => 'Auto Rickshaw Battery', 'icon' => 'bike', 'sort_order' => 45, 'is_active' => true, 'is_featured' => true,
            ]);

            $product = Product::updateOrCreate(['slug' => 'china-power-man-6-dm-120ah'], [
                'category_id' => $category->id,
                'name' => 'China Power Man 6-DM-120AH',
                'subtitle' => '12V 120Ah | Powder battery | Battery rickshaw',
                'sku' => 'SF-017',
                'brand' => 'China Power Man',
                'voltage' => 12,
                'capacity_ah' => 120,
                'technology' => 'Powder',
                'dry_charged' => false,
                'recommended_for' => 'Battery auto rickshaws and rickshaw vans',
                'short_description' => 'Powder battery for battery auto rickshaws (Model 160). Sealed, no acid top-up, built for daily stop and go runs.',
                'description' => '<p>China Power Man 6-DM-120AH (Model 160) is a powder battery made for battery auto rickshaws. It comes sealed, so there is no acid to fill or top up.</p>'
                    .'<h3>At a glance</h3><ul><li>12V, 120Ah (6-DM)</li><li>Powder battery, maintenance free</li><li>For battery auto rickshaws and rickshaw vans</li></ul>'
                    .'<h3>Before you buy</h3><p>Rickshaws usually run on a set of batteries. Tell us how many your rickshaw takes and we will price the full set.</p>',
                'regular_price' => 12500,
                'sale_price' => 11800,
                'stock' => 40,
                'image' => 'images/sf/products/china-power-man-6-dm-120ah-3.jpg',
                'badge' => 'New',
                'is_active' => true,
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_wholesale' => true,
                'exchange_discount' => 1800,
                'acid_fill_price' => null,
                'install_price' => 300,
            ]);
            $product->images()->where('path', 'images/sf/products/china-power-man-6-dm-120ah-3.jpg')->delete();
            $this->gallery($product, ['china-power-man-6-dm-120ah-2.jpg']);

            $nexcell = Product::where('slug', 'nexcell-6-dga-12v-235')->first();
            if ($nexcell) {
                $nexcell->update(['recommended_for' => 'Easy bikes and battery auto rickshaws', 'image' => 'images/sf/products/nexcell-6-dga-12v-235-v3.jpg']);
                $this->gallery($nexcell, ['nexcell-6-dga-12v-235-4.jpg']);
            }

            // Category images double as the left panel of the home "batteries by use" section.
            foreach (['easy-bike-battery', 'auto-rickshaw-battery', 'ips-inverter-battery', 'car-jeep-battery', 'solar-battery'] as $slug) {
                if (is_file(public_path("images/sf/use/{$slug}-v2.jpg"))) {
                    Category::where('slug', $slug)->whereNull('image')->update(['image' => "images/sf/use/{$slug}-v2.jpg"]);
                }
            }
        });
    }

    private function gallery(Product $product, array $files): void
    {
        foreach ($files as $i => $file) {
            $path = 'images/sf/products/'.$file;
            if (is_file(public_path($path)) && ! $product->images()->where('path', $path)->exists()) {
                $product->images()->create(['path' => $path, 'sort_order' => 10 + $i]);
            }
        }
    }
}
