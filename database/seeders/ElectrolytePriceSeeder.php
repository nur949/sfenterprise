<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Electrolyte option on every battery (2026-10-27). A bigger battery takes more electrolyte, so the
 * starting price steps up with capacity. The client corrects any amount per product in the admin
 * (Products > Service options). Safe to re-run; it overwrites these starting values.
 *
 *   php artisan db:seed --class=ElectrolytePriceSeeder
 */
class ElectrolytePriceSeeder extends Seeder
{
    /** Up to this many Ah => price in taka. Batteries above the last step, or with no capacity set, use the top price. */
    public const STEPS = [60 => 300, 100 => 450, 150 => 600, 200 => 750];

    public const TOP = 900;

    public function run(): void
    {
        foreach (Product::all(['id', 'capacity_ah']) as $product) {
            $product->update(['acid_fill_price' => self::priceFor($product->capacity_ah)]);
        }
    }

    public static function priceFor(?int $ah): int
    {
        if ($ah) {
            foreach (self::STEPS as $max => $price) {
                if ($ah <= $max) {
                    return $price;
                }
            }
        }

        return self::TOP;
    }
}
