<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Service charges from the client (2026-10-25): technician / installation bill 1000 Taka on every battery,
 * transport 300 Taka inside Dhaka and 400 Taka outside. All three stay editable in the admin. Safe to re-run.
 *
 *   php artisan db:seed --class=ServiceChargeSeeder
 */
class ServiceChargeSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->update(['install_price' => 1000]);

        Setting::set('delivery_inside', '300');
        Setting::set('delivery_outside', '400');
    }
}
