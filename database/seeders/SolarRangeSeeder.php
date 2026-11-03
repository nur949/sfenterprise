<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Pollo Supreme Solar range (2026-10-25): Solar-30 to Solar-130, from the client's box renders.
 * Capacity (Ah at 10 hour rate) and guarantee come from the boxes. Prices are starting values
 * for the client to correct from the admin. Safe to re-run: updates by slug.
 *
 *   php artisan db:seed --class=SolarRangeSeeder
 */
class SolarRangeSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'solar-battery')->firstOrFail();

        // Ah => [warranty months, regular price, sale price, sku]
        $range = [
            30 => [30, 4800, 4500, 'SF-018'],
            40 => [36, 6200, 5800, 'SF-019'],
            60 => [60, 8800, 8200, 'SF-020'],
            80 => [60, 11200, 10500, 'SF-021'],
            100 => [60, 13700, 12800, 'SF-022'],
            130 => [60, 17300, 16200, 'SF-023'],
        ];

        DB::transaction(function () use ($range, $category) {
            foreach ($range as $ah => [$months, $regular, $sale, $sku]) {
                $image = "images/sf/products/pollo-supreme-solar-{$ah}.webp";
                $warranty = $months % 12 === 0 ? ($months / 12).' years' : $months.' months';
                $short = "12V {$ah}Ah solar battery (10 hour rate) for solar home systems, with a {$warranty} guarantee.";

                Product::updateOrCreate(['slug' => "pollo-supreme-solar-{$ah}"], [
                    'category_id' => $category->id,
                    'name' => "Pollo Supreme Solar-{$ah}",
                    'subtitle' => "12V {$ah}Ah | Solar battery | {$warranty} guarantee",
                    'sku' => $sku,
                    'brand' => 'Pollo Supreme',
                    'series' => 'Pollo Supreme Solar',
                    'voltage' => 12,
                    'capacity_ah' => $ah,
                    'technology' => 'Deep Cycle',
                    'dry_charged' => false,
                    'warranty_months' => $months,
                    'recommended_for' => 'Solar home systems',
                    'short_description' => $short,
                    'description' => "<p>{$short} Built for long life and high solar efficiency, with low maintenance.</p>"
                        ."<h3>At a glance</h3><ul><li>12V {$ah}Ah at 10 hour rate</li><li>Long life, low maintenance</li><li>{$warranty} satisfaction guarantee</li></ul>"
                        .'<h3>Before you buy</h3><p>Tell us your solar panel size and the load you run at night, and we will suggest the right capacity.</p>'
                        .'<p>Warranty is handled by SF Enterprise. Keep your invoice, it is needed for a warranty claim.</p>',
                    'regular_price' => $regular,
                    'sale_price' => $sale,
                    'stock' => 40,
                    'image' => $image,
                    'badge' => 'New',
                    'is_active' => true,
                    'is_new_arrival' => true,
                    'is_wholesale' => true,
                    'exchange_discount' => round($ah * 15 / 50) * 50,
                    'acid_fill_price' => null,
                    'install_price' => 300,
                ]);
            }
        });
    }
}
