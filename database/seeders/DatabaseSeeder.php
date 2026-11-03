<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        File::ensureDirectoryExists(public_path('uploads'));

        // The first admin comes from .env, so no login or password lives in the repository.
        throw_if(blank(config('app.seed_admin_password')), RuntimeException::class, 'Set SEED_ADMIN_PASSWORD in .env before seeding.');

        User::create([
            'name' => 'Admin',
            'email' => config('app.seed_admin_email'),
            'password' => bcrypt(config('app.seed_admin_password')),
            'is_admin' => true,
        ]);

        $settings = [
            'site_name' => 'SF Enterprise',
            'hotline' => '+8801700000000',
            'whatsapp' => '8801700000000',
            'delivery_inside' => '150',
            'delivery_outside' => '300',
            'currency' => '৳',
        ];
        foreach ($settings as $k => $v) {
            Setting::set($k, $v);
        }

        Coupon::create(['code' => 'WELCOME200', 'type' => 'fixed', 'value' => 200, 'min_order' => 10000]);

        Customer::create(['name' => 'Demo Customer', 'phone' => '01700000000', 'address' => 'Arambagh, Dhaka']);

        $this->call(SfEnterpriseSeeder::class);
    }
}
