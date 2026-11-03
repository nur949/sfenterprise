<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Nexcell 6-DGA-12V-235 (2026-10-25): the client's scale poster shows a 29.4 kg dry weight, which buyers use
 * to judge lead content. The weight goes into the specs and the poster into the product gallery. The client
 * also says Nexcell is for easy bikes and Mishuk. Safe to re-run.
 *
 *   php artisan db:seed --class=NexcellWeightSeeder
 */
class NexcellWeightSeeder extends Seeder
{
    private const POSTER = 'images/sf/products/nexcell-6-dga-12v-235-weight.jpg';

    public function run(): void
    {
        $product = Product::where('slug', 'nexcell-6-dga-12v-235')->first();
        if (! $product) {
            return;
        }

        $product->update(['weight_kg' => 29.4, 'recommended_for' => 'Easy bike and Mishuk']);

        if (is_file(public_path(self::POSTER)) && ! $product->images()->where('path', self::POSTER)->exists()) {
            $product->images()->create(['path' => self::POSTER, 'sort_order' => 1]);
        }
    }
}
