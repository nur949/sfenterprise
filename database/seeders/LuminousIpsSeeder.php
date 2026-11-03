<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Client request (2026-10-28): Luminous IPS machines, in a new "IPS Inverter" category. Photos are the
 * official Luminous product shots (the client's pictures carried other dealers' names). Specs come from
 * luminousindia.com; prices are the going Bangladesh market rate for the machine alone (no battery), checked
 * on BDStall, Banglastall and Tahaeshop on 2026-10-28, with the regular price at the top of the range.
 * Warranty is the 2 years Bangladesh dealers give. Created once, so admin edits are kept. Safe to re-run.
 *
 *   php artisan db:seed --class=LuminousIpsSeeder
 */
class LuminousIpsSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['slug' => 'ips-inverter'], [
            'name' => 'IPS Inverter',
            'image' => 'images/sf/products/luminous-eco-watt-neo-1050.webp',
            'icon' => 'plug',
            'sort_order' => 12,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $this->save('luminous-eco-watt-neo-800', 'SF-027', $category->id, [
            'name' => 'Luminous Eco Watt Neo 800',
            'subtitle' => '700VA | 588W | Square wave | 24 months warranty',
            'technology' => '700VA Square Wave IPS',
            'weight_kg' => 7.8,
            'length_mm' => 275,
            'width_mm' => 262,
            'height_mm' => 124,
            'recommended_for' => 'Small homes and shops: fans, lights, router and TV',
            'regular_price' => 9000,
            'sale_price' => 8500,
        ], 'Luminous Eco Watt Neo 800, a 700VA square wave IPS for homes and small shops. Runs on one 12V battery and carries up to 588W.', [
            '700VA, 588W maximum load', 'One 12V battery (tubular, flat plate or SMF)', 'Square wave output with UPS and Eco mode', 'Microprocessor control with overload and low battery alarms',
        ]);

        $this->save('luminous-eco-watt-neo-1050', 'SF-028', $category->id, [
            'name' => 'Luminous Eco Watt Neo 1050',
            'subtitle' => '900VA | 756W | Square wave | 24 months warranty',
            'technology' => '900VA Square Wave IPS',
            'weight_kg' => 9.3,
            'recommended_for' => 'Homes: up to 5 fans and 10 lights, router and TV',
            'regular_price' => 11500,
            'sale_price' => 10500,
        ], 'Luminous Eco Watt Neo 1050, a 900VA square wave IPS that keeps up to 5 fans and 10 lights running in a power cut. Runs on one 12V battery of 80Ah to 250Ah.', [
            '900VA, 756W maximum load', 'One 12V battery, 80Ah to 250Ah', 'UPS mode (180V to 260V) and wider Eco mode', 'Protection against overload, short circuit, overcharge and overheating',
        ]);

        $this->save('luminous-eco-volt-neo-1050', 'SF-029', $category->id, [
            'name' => 'Luminous Eco Volt Neo 1050',
            'subtitle' => '900VA | 756W | Pure sine wave | 24 months warranty',
            'technology' => '900VA Pure Sine Wave IPS',
            'weight_kg' => 9.5,
            'length_mm' => 275,
            'width_mm' => 262,
            'height_mm' => 120,
            'recommended_for' => 'Homes and offices: fans, lights, computers, fridge and other sensitive appliances',
            'regular_price' => 14500,
            'sale_price' => 13500,
        ], 'Luminous Eco Volt Neo 1050, a 900VA pure sine wave IPS. Clean power like the grid, so fans run quieter and computers and other sensitive appliances are safe. Runs on one 12V battery.', [
            '900VA, 756W maximum load', 'Pure sine wave output', 'One 12V battery', 'Fast battery charging, even from low mains voltage',
        ]);
    }

    /** Creates the product once; later runs leave it (and any admin edits) alone. */
    private function save(string $slug, string $sku, int $categoryId, array $data, string $short, array $points): void
    {
        if (Product::where('slug', $slug)->exists()) {
            return;
        }

        $glance = implode('', array_map(fn ($p) => '<li>'.e($p).'</li>', $points));

        Product::create($data + [
            'slug' => $slug,
            'sku' => Product::where('sku', $sku)->exists() ? null : $sku,
            'category_id' => $categoryId,
            'brand' => 'Luminous',
            'voltage' => 12,
            'warranty_months' => 24,
            'short_description' => $short,
            'description' => '<p>'.e($short).'</p><h3>At a glance</h3><ul>'.$glance.'</ul>'
                .'<h3>Before you buy</h3><p>The IPS comes without a battery. Tell us what you want to run in a power cut and we will suggest the battery to pair with it.</p>'
                .'<p>Warranty is handled by SF Enterprise. Keep your invoice, it is needed for a warranty claim.</p>',
            'image' => 'images/sf/products/'.$slug.'.webp',
            'stock' => 20,
            'is_active' => true,
            'is_new_arrival' => true,
            'badge' => 'New',
        ]);
    }
}
