<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Client request (2026-10-28): a "Generator Battery" category with the Pollo Supreme N series. Each N model is
 * the same battery as a PSB model (N100 = PSB-17, N120 = PSB-21, N150 = PSB-27, N200 = PSB-29), so specs,
 * prices, dealer price and service charges are copied from that PSB product as it stands when this runs.
 * N100Z (also PSB-17, already on the site under Car & Jeep) moves to this category. Box art is the client's
 * Pollo Supreme carton with the label changed to the N model. New products are created once; safe to re-run.
 *
 *   php artisan db:seed --class=GeneratorBatterySeeder
 */
class GeneratorBatterySeeder extends Seeder
{
    /** N model => [same-as PSB slug, SKU]. */
    private const MODELS = [
        'N100' => ['pollo-supreme-psb-17', 'SF-030'],
        'N120' => ['pollo-supreme-psb-21', 'SF-031'],
        'N150' => ['pollo-supreme-psb-27', 'SF-032'],
        'N200' => ['pollo-supreme-psb-29', 'SF-033'],
    ];

    private const COPY = [
        'voltage', 'capacity_ah', 'plates', 'technology', 'dry_charged', 'warranty_months', 'weight_kg',
        'length_mm', 'width_mm', 'height_mm', 'terminal_layout', 'regular_price', 'sale_price', 'dealer_price',
        'acid_fill_price', 'exchange_discount', 'install_price', 'is_wholesale',
    ];

    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'generator-battery'], [
            'name' => 'Generator Battery',
            'image' => 'images/sf/products/pollo-supreme-n150.webp',
            'icon' => 'plug',
            'sort_order' => 47,
            'is_featured' => true,
            'is_active' => true,
        ]);

        foreach (self::MODELS as $model => [$sameAs, $sku]) {
            $slug = 'pollo-supreme-'.strtolower($model);
            $psb = Product::where('slug', $sameAs)->first();
            if (! $psb || Product::where('slug', $slug)->exists()) {
                continue;
            }

            $short = "Pollo Supreme {$model}, {$psb->voltage}V {$psb->capacity_ah}Ah {$psb->plates} plate battery for generators. "
                .'Same battery as the '.str_replace('Pollo Supreme ', '', $psb->name).': dry charged and low maintenance.';

            Product::create($psb->only(self::COPY) + [
                'category_id' => $category->id,
                'name' => "Pollo Supreme {$model}",
                'slug' => $slug,
                'sku' => Product::where('sku', $sku)->exists() ? null : $sku,
                'subtitle' => "{$psb->voltage}V {$psb->capacity_ah}Ah | {$psb->plates} plates | {$psb->warranty_months} months warranty",
                'brand' => 'Pollo Supreme',
                'series' => 'Pollo Supreme N',
                'recommended_for' => 'Generators',
                'short_description' => $short,
                'description' => '<p>'.e($short).'</p>'
                    .'<h3>Before you buy</h3><p>Tell us your generator model and the battery it uses now, and we will confirm the size and terminal layout.</p>'
                    .'<p>Warranty is handled by SF Enterprise. Keep your invoice, it is needed for a warranty claim.</p>',
                'image' => "images/sf/products/{$slug}.webp",
                'stock' => 40,
                'is_active' => true,
                'is_new_arrival' => true,
                'badge' => 'New',
            ]);
        }

        // N100Z joins the generator range; its photo becomes the matching carton unless the admin changed it.
        $n100z = Product::where('slug', 'pollo-supreme-n100z')->first();
        if ($n100z) {
            $n100z->category_id = $category->id;
            $n100z->recommended_for = 'Generators, jeeps and microbuses';
            if ($n100z->image === 'images/sf/products/pollo-supreme-n100z.jpg') {
                $n100z->image = 'images/sf/products/pollo-supreme-n100z.webp';
            }
            $n100z->save();
        }
    }
}
