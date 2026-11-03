<?php

namespace Database\Seeders;

use App\Models\Dealer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Imports the client's dealer list. Safe to run again on live: rows are matched
 * by shop name and district, so dealers added from the admin are left alone.
 */
class DealerListSeeder extends Seeder
{
    public function run(): void
    {
        $rows = require database_path('seeders/data/dealers.php');

        DB::transaction(function () use ($rows) {
            foreach ($rows as [$shop, $contact, $phone, $district, $area, $address]) {
                Dealer::updateOrCreate(
                    ['shop_name' => $shop, 'district' => $district],
                    [
                        'contact_name' => $contact,
                        'phone' => $phone,
                        'area' => $area,
                        'address' => $address,
                        'is_active' => true,
                    ],
                );
            }
        });
    }
}
