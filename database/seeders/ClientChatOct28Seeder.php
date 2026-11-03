<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Notice;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Client voice notes, 28 October 2026 (afternoon):
 * - China Power Man 6-DM-120AH and 6-DM-185AH: 2 months guarantee and warranty from the delivery date.
 * - Office address for now: SP Road, Kallyanpur, Mirpur, Dhaka (was Arambagh, Motijheel).
 * - Generator Battery category shows canopy diesel generators (picture sent by the client) instead of the battery box.
 * Safe to re-run.
 *
 *   php artisan db:seed --class=ClientChatOct28Seeder
 */
class ClientChatOct28Seeder extends Seeder
{
    public function run(): void
    {
        $note = '<h3>গ্যারান্টি ও ওয়ারেন্টি</h3><p lang="bn">ডেলিভারির তারিখ থেকে ২ মাসের গ্যারান্টি ও ওয়ারেন্টি। ইনভয়েস রেখে দিন, দাবি করার সময় লাগবে।</p>';
        foreach (Product::whereIn('slug', ['china-power-man-6-dm-120ah', 'china-power-man-6-dm-185ah'])->get() as $product) {
            $product->warranty_months = 2;
            if (! str_contains((string) $product->subtitle, 'warranty')) {
                $product->subtitle = trim($product->subtitle.' | 2 months warranty', ' |');
            }
            if (! str_contains((string) $product->description, 'গ্যারান্টি ও ওয়ারেন্টি')) {
                $product->description = $product->description.$note;
            }
            $product->save();
        }

        Setting::set('address', 'এস পি রোড, কল্যানপুর, মিরপুর, ঢাকা');

        foreach (Notice::where('body', 'like', '%আরামবাগ অফিসে%')->get() as $notice) {
            $notice->update(['body' => str_replace('আরামবাগ অফিসে', 'আমাদের অফিসে', $notice->body)]);
        }

        // The client's own canopy generator picture (2x2 crop), replacing the battery box or the earlier stock photo.
        Category::where('slug', 'generator-battery')
            ->whereIn('image', ['images/sf/products/pollo-supreme-n150.webp', 'images/sf/use/generator-battery.webp'])
            ->update(['image' => 'images/sf/use/generator-battery-v2.webp']);
    }
}
