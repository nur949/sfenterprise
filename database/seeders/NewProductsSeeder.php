<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Two models from the 1 October 2026 price list that were not on the site (2026-10-28): Pollo Supreme N100Z
 * and the Nexcell Mishuk battery. No spec sheet or photo was found online, so only what the price list and
 * the model name say is filled in (plates, Ah of the Mishuk battery and dimensions stay empty), and the
 * images are stand-ins made from the brand's own box art until the client sends real photos.
 * Prices, guarantee and dealer price come from PriceListSeeder, which runs after this. Safe to re-run.
 *
 *   php artisan db:seed --class=NewProductsSeeder && php artisan db:seed --class=PriceListSeeder
 */
class NewProductsSeeder extends Seeder
{
    public function run(): void
    {
        $car = Category::where('slug', 'car-jeep-battery')->firstOrFail();
        $easyBike = Category::where('slug', 'easy-bike-battery')->firstOrFail();

        $short = 'Pollo Supreme N100Z, 12V 100Ah heavy duty battery for jeeps, microbuses and pickups. Dry charged and low maintenance.';
        $this->save('pollo-supreme-n100z', 'SF-025', [
            'category_id' => $car->id,
            'name' => 'Pollo Supreme N100Z',
            'subtitle' => '12V 100Ah | 12 months warranty',
            'brand' => 'Pollo Supreme',
            'series' => 'Pollo Supreme Car',
            'voltage' => 12,
            'capacity_ah' => 100,
            'technology' => 'Lead Acid',
            'dry_charged' => true,
            'recommended_for' => 'Jeeps, microbuses and pickups',
            'short_description' => $short,
            'description' => "<p>{$short}</p>"
                .'<h3>Before you buy</h3><p>Tell us your vehicle model and the battery it uses now, and we will confirm the size and terminal layout.</p>'
                .'<p>Warranty is handled by SF Enterprise. Keep your invoice, it is needed for a warranty claim.</p>',
            'image' => 'images/sf/products/pollo-supreme-n100z.jpg',
            'acid_fill_price' => 450,
            'exchange_discount' => 1500,
            'install_price' => 1000,
        ]);

        $short = 'Nexcell Mishuk battery, 12V deep cycle lead acid battery for Mishuk and other three wheelers.';
        $this->save('nexcell-mishuk', 'SF-026', [
            'category_id' => $easyBike->id,
            'name' => 'Nexcell Mishuk Battery',
            'subtitle' => '12V | Deep cycle | 6 months warranty',
            'brand' => 'Nexcell',
            'voltage' => 12,
            'technology' => 'Deep Cycle',
            'dry_charged' => false,
            'recommended_for' => 'Mishuk',
            'short_description' => $short,
            'description' => "<p>{$short}</p>"
                .'<h3>Before you buy</h3><p>Call us with your Mishuk model and we will confirm the right battery and how many you need.</p>'
                .'<p>Warranty is handled by SF Enterprise. Keep your invoice, it is needed for a warranty claim.</p>',
            'image' => 'images/sf/products/nexcell-mishuk.jpg',
            'install_price' => 1000,
        ]);
    }

    /** Creates the product once; later runs leave it (and any admin edits) alone. */
    private function save(string $slug, string $sku, array $data): void
    {
        $product = Product::where('slug', $slug)->first();
        if ($product) {
            return;
        }

        Product::create($data + [
            'slug' => $slug,
            'sku' => Product::where('sku', $sku)->exists() ? null : $sku,
            'regular_price' => 0,
            'stock' => 40,
            'is_active' => true,
            'is_new_arrival' => true,
            'badge' => 'New',
        ]);
    }
}
