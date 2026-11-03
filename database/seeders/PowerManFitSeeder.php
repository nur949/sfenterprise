<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * China Power Man 6-DM-120AH (2026-10-26): the client's photos of the vehicles it fits, battery
 * pedal rickshaws and pedal cargo vans, go into the product gallery, and the copy names them.
 * Safe to re-run.
 *
 *   php artisan db:seed --class=PowerManFitSeeder
 */
class PowerManFitSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::where('slug', 'china-power-man-6-dm-120ah')->first();
        if (! $product) {
            return;
        }

        $product->update([
            'recommended_for' => 'Battery rickshaws and pedal cargo vans',
            'subtitle' => '12V 120Ah | Powder battery | Rickshaw and van',
            'short_description' => 'Powder battery for battery rickshaws and pedal cargo vans. Sealed, no acid top-up, built for daily stop and go runs.',
            'description' => '<p>China Power Man 6-DM-120AH (Model 160) is a powder battery for battery rickshaws and pedal cargo vans. It comes sealed, so there is no acid to fill or top up.</p>'
                .'<h3>Fits these vehicles</h3><ul><li>Battery pedal rickshaws, every body and hood style</li><li>Pedal cargo vans: flat platform, side rail and high side box vans</li></ul>'
                .'<h3>At a glance</h3><ul><li>12V, 120Ah (6-DM)</li><li>Powder battery, maintenance free</li><li>Handles heavy loads on daily runs</li></ul>'
                .'<h3>Before you buy</h3><p>Rickshaws and vans usually run on a set of batteries. Tell us how many your vehicle takes and we will price the full set.</p>',
        ]);

        // 2026-10-27: the two 12-up sheets are replaced by single vehicle photos.
        $product->images()->whereIn('path', [
            'images/sf/products/china-power-man-fits-rickshaw.webp',
            'images/sf/products/china-power-man-fits-van.webp',
        ])->delete();

        // One rickshaw and one van photo, cut from the sheets; any other vehicle photos are removed.
        $keep = ['images/sf/products/power-man/rickshaw-01.webp' => 20, 'images/sf/products/power-man/van-03.webp' => 21];
        $product->images()->where('path', 'like', 'images/sf/products/power-man/%')->whereNotIn('path', array_keys($keep))->delete();
        foreach ($keep as $path => $order) {
            if (is_file(public_path($path)) && ! $product->images()->where('path', $path)->exists()) {
                $product->images()->create(['path' => $path, 'sort_order' => $order]);
            }
        }
    }
}
