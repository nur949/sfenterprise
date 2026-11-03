<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Heavy Vehicle Battery (2026-10-27): the client says the PSB series is not a solar battery; it is used in
 * buses, trucks, pickups, lorries and boats. PSB-17 to PSB-29 move out of Solar into this category and
 * their copy is corrected. Safe to re-run: matched by slug.
 *
 *   php artisan db:seed --class=HeavyVehicleCategorySeeder
 */
class HeavyVehicleCategorySeeder extends Seeder
{
    private const USE = 'Bus, truck, pickup, lorry and boat';

    public function run(): void
    {
        DB::transaction(function () {
            $category = Category::updateOrCreate(['slug' => 'heavy-vehicle-battery'], [
                'name' => 'Heavy Vehicle Battery',
                'icon' => 'truck',
                'image' => 'images/sf/use/heavy-vehicle-battery-client-v2.jpg',
                'sort_order' => 46,
                'is_active' => true,
                'is_featured' => true,
            ]);

            foreach (Product::where('slug', 'like', 'pollo-supreme-psb-%')->get() as $product) {
                $rating = trim(($product->voltage ? $product->voltage.'V ' : '').($product->capacity_ah ? $product->capacity_ah.'Ah' : ''));
                $short = "{$product->name}, {$rating} heavy vehicle battery for buses, trucks, pickups, lorries and boats.";

                $product->update([
                    'category_id' => $category->id,
                    'recommended_for' => self::USE,
                    'short_description' => $short,
                    'description' => "<p>{$short} Dry charged and low maintenance, with strong starting power for large diesel engines.</p>"
                        .'<h3>Where it fits</h3><ul><li>Buses and coaches</li><li>Trucks, covered vans and lorries</li><li>Pickups</li><li>Boats and ships (jahaj)</li></ul>'
                        .'<h3>Before you buy</h3><p>Tell us your vehicle model and the battery it uses now, and we will match the capacity and terminal layout.</p>'
                        .'<p>Warranty is handled by SF Enterprise. Keep your invoice, it is needed for a warranty claim.</p>',
                ]);
            }
        });
    }
}
