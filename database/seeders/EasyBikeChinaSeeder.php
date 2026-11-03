<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Imported easy bike batteries from the client's photos, 2026-11-01: Delta Plus, Jujiang, Golden Camel,
 * Master and Kungfu Superior. None of these models has a published price in Bangladesh, so the prices are
 * starting values near the 140Ah easy bike market rate for the client to correct from the admin.
 * Safe to re-run: updates by slug.
 *
 *   php artisan db:seed --class=EasyBikeChinaSeeder
 */
class EasyBikeChinaSeeder extends Seeder
{
    public function run(): void
    {
        $usageGuide = '<h3 lang="bn">প্রথমবার চার্জ</h3><ol lang="bn"><li>ব্যাটারিতে অবশ্যই <strong>১.২৮০ গ্রাভিটির এসিড</strong> দিতে হবে।</li><li>এরপর একটানা <strong>১২ ঘণ্টা</strong> চার্জ দিন।</li><li>২ ঘণ্টা রেখে ঠান্ডা করুন, তারপর আবার একটানা ১২ ঘণ্টা চার্জ দিন।</li><li>আবারও ২ ঘণ্টা ঠান্ডা করে একটানা ১২ ঘণ্টা চার্জ দিন।</li><li>এসিড গ্রাভিটি <strong>১.৩০০</strong> উঠেছে কিনা মেপে দেখুন।</li><li>ব্যাটারি ঠান্ডা হলে তারপর ব্যবহার শুরু করুন।</li></ol>'
            .'<h3 lang="bn">প্রতিদিনের ব্যবহার</h3><ul lang="bn"><li>প্রতিদিন ফুল চার্জ করে তারপর গাড়ি চালাবেন।</li><li>প্রথম ১৫ দিন অল্প অল্প চালাবেন, এতে ব্যাটারির লাইফটাইম বেশি পাবেন।</li><li>পানির লেভেল কমে গেলে বাজার থেকে কেনা <strong>ডি-মিনারেল ওয়াটার</strong> দিন।</li></ul>'
            .'<p class="prose-warn" lang="bn"><strong>সতর্কতা: ব্যাটারিতে দ্বিতীয়বার কখনও এসিড দেবেন না।</strong> পানি কমলে শুধু ডি-মিনারেল ওয়াটার দিন।</p>';

        $products = [
            [
                'slug' => 'delta-plus-6-dga-250', 'sku' => 'SF-034', 'name' => 'Delta Plus 6-DGA-12V-250',
                'brand' => 'Delta Plus', 'series' => 'Delta Plus 6-DGA', 'capacity_ah' => null, 'weight_kg' => 29.2,
                'subtitle' => '12V | 6-DGA-250 | 29.2 kg | 6 months warranty',
                'lead' => 'Delta Plus 6-DGA-12V-250 is an ultra high capacity lead acid battery for easy bikes, built with Chinese technology. At 29.2 kg it is the heaviest plate pack in our easy bike range.',
                'points' => ['12V, model 6-DGA-12V-250', 'Weight 29.2 kg', 'Ultra high capacity lead acid, deep cycle'],
                'regular_price' => 16500, 'sale_price' => 15800,
                'gallery' => ['delta-plus-6-dga-250-box'],
            ],
            [
                'slug' => 'golden-camel-6-dga-220', 'sku' => 'SF-035', 'name' => 'Golden Camel 6-DGA-220',
                'brand' => 'Golden Camel', 'series' => null, 'capacity_ah' => null, 'weight_kg' => 29.8,
                'subtitle' => '12V | 6-DGA-220 | 29.8 kg | 6 months warranty',
                'lead' => 'Golden Camel 6-DGA-220 is an imported deep cycle lead acid battery for easy bikes. It weighs 29.8 kg on the scale.',
                'points' => ['12V, model 6-DGA-220', 'Weight 29.8 kg', 'Deep cycle lead acid'],
                'regular_price' => 15000, 'sale_price' => 14500,
                'gallery' => [],
            ],
            [
                'slug' => 'jujiang-6-dg-220', 'sku' => 'SF-036', 'name' => 'Jujiang 6-DG-220 12V 140Ah',
                'brand' => 'Jujiang', 'series' => null, 'capacity_ah' => 140, 'weight_kg' => 29.2,
                'subtitle' => '12V 140Ah | 6-DG-220 | 29.2 kg | 6 months warranty',
                'lead' => 'Jujiang 6-DG-220 is a 12V 140Ah lead acid battery made for easy bikes by Jujiang Battery Technology (China). It weighs 29.2 kg.',
                'points' => ['12V 140Ah, model 6-DG-220', 'Weight 29.2 kg', 'Made for easy bikes'],
                'regular_price' => 14500, 'sale_price' => 13900,
                'gallery' => [],
            ],
            [
                'slug' => 'kungfu-superior-6-dga-220', 'sku' => 'SF-037', 'name' => 'Kungfu Superior 6-DGA-220 12V 140Ah',
                'brand' => 'Kungfu Superior', 'series' => null, 'capacity_ah' => 140, 'weight_kg' => 29.38,
                'subtitle' => '12V 140Ah | 6-DGA-220 | 29.38 kg | 6 months warranty',
                'lead' => 'Kungfu Superior 6-DGA-220 is a 12V 140Ah lead acid battery for easy bikes, sold as high power and longer life. It weighs 29.38 kg.',
                'points' => ['12V 140Ah, model 6-DGA-220', 'Weight 29.38 kg', 'High power lead acid, made for easy bikes'],
                'regular_price' => 14500, 'sale_price' => 13900,
                'gallery' => ['kungfu-superior-6-dga-220-box'],
            ],
            [
                'slug' => 'master-6-dga-220', 'sku' => 'SF-038', 'name' => 'Master Battery 6-DGA-220 12V 140Ah',
                'brand' => 'Master Battery', 'series' => null, 'capacity_ah' => 140, 'weight_kg' => null,
                'subtitle' => '12V 140Ah | 6-DGA-220 | 6 months warranty',
                'lead' => 'Master Battery 6-DGA-220 is a 12V 140Ah lead acid battery for easy bikes, imported from China.',
                'points' => ['12V 140Ah, model 6-DGA-220', 'Deep cycle lead acid', 'Made for easy bikes'],
                'regular_price' => 14000, 'sale_price' => 13500,
                'gallery' => ['master-6-dga-220-box'],
            ],
        ];

        DB::transaction(function () use ($products, $usageGuide) {
            $category = Category::where('slug', 'easy-bike-battery')->firstOrFail();

            foreach ($products as $p) {
                $product = Product::updateOrCreate(['slug' => $p['slug']], [
                    'category_id' => $category->id,
                    'name' => $p['name'],
                    'subtitle' => $p['subtitle'],
                    'sku' => $p['sku'],
                    'brand' => $p['brand'],
                    'series' => $p['series'],
                    'voltage' => 12,
                    'capacity_ah' => $p['capacity_ah'],
                    'weight_kg' => $p['weight_kg'],
                    'technology' => 'Deep Cycle',
                    'dry_charged' => false,
                    'warranty_months' => 6,
                    'recommended_for' => 'Easy bike and Mishuk',
                    'short_description' => $p['lead'],
                    'description' => '<p>'.$p['lead'].'</p>'
                        .'<h3>At a glance</h3><ul><li>'.implode('</li><li>', $p['points']).'</li><li>6 months warranty</li></ul>'
                        .'<h3>Before you buy</h3><p>Easy bikes run on a set of batteries, usually four or five. Tell us your easy bike model and we will price the full set.</p>'
                        .'<p>Warranty is handled by SF Enterprise. Keep your invoice, it is needed for a warranty claim.</p>',
                    'usage_guide' => $usageGuide,
                    'regular_price' => $p['regular_price'],
                    'sale_price' => $p['sale_price'],
                    'stock' => 40,
                    'image' => 'images/sf/products/'.$p['slug'].'.webp',
                    'badge' => 'New',
                    'is_active' => true,
                    'is_new_arrival' => true,
                    'is_wholesale' => true,
                    'is_imported' => true,
                    'exchange_discount' => 1500,
                    'acid_fill_price' => 900,
                    'install_price' => 1000,
                ]);

                foreach ($p['gallery'] as $i => $name) {
                    $path = 'images/sf/products/'.$name.'.webp';
                    if (is_file(public_path($path)) && ! $product->images()->where('path', $path)->exists()) {
                        $product->images()->create(['path' => $path, 'sort_order' => 10 + $i]);
                    }
                }
            }
        });
    }
}
