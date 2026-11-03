<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Battery specs printed on the SF Enterprise packaging, matched by product slug. Updates only, so it is safe to re-run.
 * Size, weight and CCA are not printed on the boxes and stay empty until the client supplies them.
 * Service option amounts are starting values for the client to correct from the admin.
 *
 *   php artisan db:seed --class=BatterySpecSeeder
 */
class BatterySpecSeeder extends Seeder
{
    public function run(): void
    {
        $ips = 'IPS, inverter and UPS backup';
        $solar = 'Solar home systems';

        // slug => [brand, series, volts, Ah, plates, technology, dry charged, warranty months, terminal, recommended for]
        $specs = [
            'pollo-supreme-hpd-200t' => ['Pollo Supreme', 'Pollo Supreme HPD Tubular', 12, 200, null, 'Tubular', false, 24, null, $ips],
            'pollo-supreme-hpd-225t' => ['Pollo Supreme', 'Pollo Supreme HPD Tubular', 12, 225, null, 'Tubular', false, 24, null, $ips],
            'nexcell-hpd-225t' => ['Nexcell', null, 12, 225, null, 'Tubular', false, 24, null, $ips],
            'pollo-supreme-ptb-250' => ['Pollo Supreme', null, 12, 230, null, 'Tall Tubular', false, 30, null, $ips],
            'pollo-supreme-hpd-100' => ['Pollo Supreme', 'Pollo Supreme HPD', 12, 100, null, 'Lead Acid', true, 18, null, $ips],
            'pollo-supreme-hpd-130' => ['Pollo Supreme', 'Pollo Supreme HPD', 12, 130, null, 'Lead Acid', true, 18, null, $ips],
            'pollo-supreme-hpd-165' => ['Pollo Supreme', 'Pollo Supreme HPD', 12, 165, null, 'Lead Acid', true, 18, null, $ips],
            'pollo-supreme-hpd-200' => ['Pollo Supreme', 'Pollo Supreme HPD', 12, 200, null, 'Lead Acid', true, 18, null, $ips],
            'pollo-supreme-psb-17' => ['Pollo Supreme', 'Pollo Supreme PSB', 12, 100, 17, 'Lead Acid', true, 12, null, $solar],
            'pollo-supreme-psb-21' => ['Pollo Supreme', 'Pollo Supreme PSB', 12, 130, 21, 'Lead Acid', true, 12, null, $solar],
            'pollo-supreme-psb-27' => ['Pollo Supreme', 'Pollo Supreme PSB', 12, 165, 27, 'Lead Acid', true, 12, null, $solar],
            'pollo-supreme-psb-29' => ['Pollo Supreme', 'Pollo Supreme PSB', 12, 200, 29, 'Lead Acid', true, 12, null, $solar],
            'pollo-supreme-ns60l' => ['Pollo Supreme', 'Pollo Supreme Car', 12, 45, 13, 'Lead Acid', true, 12, 'Left positive (L)', 'Private cars such as the Honda Civic'],
            'pollo-supreme-ns70' => ['Pollo Supreme', 'Pollo Supreme Car', 12, 65, 13, 'Lead Acid', true, 12, null, 'Private cars, jeeps and micro buses'],
            'pollo-supreme-nx-120-7' => ['Pollo Supreme', 'Pollo Supreme Car', 12, 80, 17, 'Lead Acid', true, 12, null, 'Jeeps and SUVs such as the Pajero and Land Cruiser Prado'],
            'nexcell-6-dga-12v-235' => ['Nexcell', null, 12, null, null, 'Deep Cycle', false, 6, null, 'Easy bikes and battery rickshaws'],
        ];

        foreach ($specs as $slug => [$brand, $series, $volts, $ah, $plates, $tech, $dry, $warranty, $terminal, $for]) {
            Product::where('slug', $slug)->update([
                'brand' => $brand,
                'series' => $series,
                'voltage' => $volts,
                'capacity_ah' => $ah,
                'plates' => $plates,
                'technology' => $tech,
                'dry_charged' => $dry,
                'warranty_months' => $warranty,
                'terminal_layout' => $terminal,
                'recommended_for' => $for,
                // Starting values: exchange credit scales with capacity; filling only matters for dry charged stock.
                'exchange_discount' => $ah ? round($ah * 15 / 50) * 50 : 1500,
                'acid_fill_price' => $dry ? 300 : null,
                'install_price' => 300,
            ]);
        }
    }
}
