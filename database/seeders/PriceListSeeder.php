<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Pollo Supreme / Nexcell price list effective 1 October 2026 (signed sheet from the client, 2026-10-27).
 * The sheet holds invoice (dealer) prices: they are kept as the dealer price (Dealer Price page) and the
 * website price is 20% above (client, 2026-10-28; first said 15% in a voice note). The old made-up "regular"
 * price is dropped, so no fake discount shows. Items listed "With
 * Electrolyte" already include it, so their separate electrolyte option is removed. Products not on the
 * sheet (China Power Man, Nexcell HPD-225T) are left alone. Safe to re-run: always priced from the sheet.
 *
 *   php artisan db:seed --class=PriceListSeeder
 */
class PriceListSeeder extends Seeder
{
    private const MARKUP = 1.20;

    /** slug => [invoice price, guarantee months, price includes electrolyte]. */
    private const PRICES = [
        'pollo-supreme-ns60l' => [6450, 12, false],
        'pollo-supreme-ns70' => [9350, 12, false],
        'pollo-supreme-nx-120-7' => [11100, 12, false],
        'pollo-supreme-psb-17' => [12800, 12, false],
        'pollo-supreme-psb-21' => [15200, 12, false],
        'pollo-supreme-psb-27' => [18990, 12, false],
        'pollo-supreme-psb-29' => [20690, 12, false],
        'pollo-supreme-hpd-100' => [13100, 18, false],
        'pollo-supreme-hpd-130' => [16100, 18, false],
        'pollo-supreme-hpd-165' => [19999, 18, false],
        'pollo-supreme-hpd-200' => [23890, 18, false],
        'pollo-supreme-hpd-200t' => [24600, 24, true],
        'pollo-supreme-hpd-225t' => [25900, 24, true],
        'pollo-supreme-ptb-250' => [29350, 30, true],
        'nexcell-6-dga-12v-235' => [15517, 6, false],
        'nexcell-mishuk' => [13300, 6, false],
        'pollo-supreme-n100z' => [13400, 12, false],
        'pollo-supreme-solar-30' => [6299, 36, true],
        'pollo-supreme-solar-40' => [7899, 36, true],
        'pollo-supreme-solar-60' => [9999, 60, true],
        'pollo-supreme-solar-80' => [11799, 60, true],
        'pollo-supreme-solar-100' => [14699, 60, true],
        'pollo-supreme-solar-130' => [18399, 60, true],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            foreach (self::PRICES as $slug => [$invoice, $months, $withElectrolyte]) {
                $price = round($invoice * self::MARKUP);
                $product = Product::where('slug', $slug)->first();
                if (! $product) {
                    continue;
                }

                // Every product with a dealer price is listed on the Dealer Price page.
                $changes = ['regular_price' => $price, 'sale_price' => null, 'dealer_price' => $invoice, 'is_wholesale' => true, 'warranty_months' => $months];
                if ($withElectrolyte) {
                    $changes['acid_fill_price'] = null;
                    $changes['dry_charged'] = false;
                }

                // Solar-30 moves from 30 to 36 months: fix the guarantee wording in its copy too.
                if ((int) $product->warranty_months !== $months && str_starts_with($slug, 'pollo-supreme-solar-')) {
                    $old = (int) $product->warranty_months.' months';
                    $new = $months % 12 === 0 ? ($months / 12).' years' : $months.' months';
                    foreach (['subtitle', 'short_description', 'description'] as $field) {
                        $changes[$field] = str_replace($old, $new, (string) $product->{$field});
                    }
                }

                $product->update($changes);
            }
        });
    }
}
