<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Van & Auto Rickshaw Battery (2026-10-26): new category for batteries that run battery rickshaws and
 * pedal cargo vans; China Power Man moves into it. The old "Auto Rickshaw Battery" category is hidden
 * while it has no products, and comes back once auto rickshaw batteries are added. Safe to re-run.
 *
 *   php artisan db:seed --class=VanRickshawCategorySeeder
 */
class VanRickshawCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $category = Category::updateOrCreate(['slug' => 'van-auto-rickshaw-battery'], [
                'name' => 'Van & Auto Rickshaw Battery',
                'icon' => 'rickshaw',
                'image' => 'images/sf/use/van-auto-rickshaw-battery-client.webp',
                'sort_order' => 44,
                'is_active' => true,
                'is_featured' => true,
            ]);

            Product::where('slug', 'china-power-man-6-dm-120ah')->update(['category_id' => $category->id]);

            $old = Category::where('slug', 'auto-rickshaw-battery')->first();
            if ($old && ! Product::where('category_id', $old->id)->where('is_active', true)->exists()) {
                $old->update(['is_active' => false]);
            }
        });
    }
}
