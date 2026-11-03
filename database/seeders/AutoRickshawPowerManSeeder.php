<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * China Power Man 6-DM-185AH (Model 300), 2026-10-26: powder battery for auto rickshaws (van / Mishuk).
 * It brings the "Auto Rickshaw Battery" category back. The price is a starting value for the client to
 * correct from the admin. Safe to re-run: updates by slug.
 *
 *   php artisan db:seed --class=AutoRickshawPowerManSeeder
 */
class AutoRickshawPowerManSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $category = Category::where('slug', 'auto-rickshaw-battery')->firstOrFail();
            $category->update(['is_active' => true]);

            $product = Product::updateOrCreate(['slug' => 'china-power-man-6-dm-185ah'], [
                'category_id' => $category->id,
                'name' => 'China Power Man 6-DM-185AH',
                'subtitle' => '12V 185Ah | Powder battery | Auto rickshaw (Mishuk)',
                'sku' => 'SF-024',
                'brand' => 'China Power Man',
                'series' => 'China Power Man 6-DM',
                'voltage' => 12,
                'capacity_ah' => 185,
                'technology' => 'Powder',
                'dry_charged' => false,
                'recommended_for' => 'Auto rickshaws, Mishuk and battery vans',
                'short_description' => 'Powder battery for auto rickshaws and Mishuk (Model 300). Sealed, no acid top-up, with the extra capacity for loaded runs.',
                'description' => '<p>China Power Man 6-DM-185AH (Model 300) is a powder battery for auto rickshaws, Mishuk and battery vans. It comes sealed, so there is no acid to fill or top up.</p>'
                    .'<h3>Fits these vehicles</h3><ul><li>Auto rickshaws and Mishuk</li><li>Battery cargo vans that carry heavy loads</li></ul>'
                    .'<h3>At a glance</h3><ul><li>12V, 185Ah (6-DM)</li><li>Powder battery, maintenance free</li><li>Higher capacity for longer daily runs</li></ul>'
                    .'<h3>Before you buy</h3><p>Auto rickshaws run on a set of batteries. Tell us how many your vehicle takes and we will price the full set.</p>',
                'regular_price' => 18500,
                'sale_price' => 17500,
                'stock' => 40,
                'image' => 'images/sf/products/china-power-man-6-dm-185ah-studio.webp',
                'badge' => 'New',
                'is_active' => true,
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_wholesale' => true,
                'exchange_discount' => 2800,
                'acid_fill_price' => null,
                'install_price' => 300,
            ]);

            $gallery = 'images/sf/products/china-power-man-6-dm-185ah-2.webp';
            if (is_file(public_path($gallery)) && ! $product->images()->where('path', $gallery)->exists()) {
                $product->images()->create(['path' => $gallery, 'sort_order' => 10]);
            }

            // Same series as the 120Ah model, so the product pages link the two capacities.
            Product::where('slug', 'china-power-man-6-dm-120ah')->update(['series' => 'China Power Man 6-DM']);
        });
    }
}
