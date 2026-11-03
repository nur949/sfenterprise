<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * SF Enterprise catalog: battery categories, the Pollo Supreme and Nexcell range, hero slides and brand settings.
 * Replaces the existing catalog (categories cascade to products, reviews and gallery images).
 * Prices are starting values for the client to correct from the admin.
 *
 *   php artisan db:seed --class=SfEnterpriseSeeder
 */
class SfEnterpriseSeeder extends Seeder
{
    /** slug => [name, icon, featured on home]. */
    private array $categories = [
        'ips-inverter-battery' => ['IPS & Inverter Battery', 'plug', true],
        'car-jeep-battery' => ['Car & Jeep Battery', 'car', true],
        'solar-battery' => ['Solar Battery', 'sun', true],
        'easy-bike-battery' => ['Easy Bike Battery', 'rickshaw', true],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            $this->settings();
            $cats = $this->categories();
            $this->products($cats);
            $this->sliders();
            $this->aboutPage();
        });

        Cache::forget('settings.all');

        $this->call([BatterySpecSeeder::class, RickshawBatterySeeder::class]);
    }

    private function settings(): void
    {
        foreach ([
            'site_name' => 'SF Enterprise',
            'site_tagline' => 'Pollo Supreme and Nexcell batteries',
            'address' => 'Arambagh, Dhaka',
            'email' => 'info@sfenterprise.com.bd',
            'topbar_shipping' => 'Cash on delivery across Bangladesh',
            'free_shipping_note' => 'Cash on delivery across Bangladesh',
            'delivery_inside' => '150',
            'delivery_outside' => '300',
            'currency' => '৳',
        ] as $k => $v) {
            Setting::set($k, $v);
        }
    }

    /** @return array<string,int> slug => id */
    private function categories(): array
    {
        Category::query()->delete();

        $ids = [];
        $i = 0;
        foreach ($this->categories as $slug => [$name, $icon, $featured]) {
            $ids[$slug] = Category::create([
                'name' => $name, 'slug' => $slug, 'icon' => $icon,
                'sort_order' => ++$i * 10, 'is_active' => true, 'is_featured' => $featured,
            ])->id;
        }

        return $ids;
    }

    private function products(array $cat): void
    {
        // [slug, name, category, specs, regular, sale, badge, flags, description]
        $rows = [
            ['pollo-supreme-hpd-200t', 'Pollo Supreme HPD-200T', 'ips-inverter-battery', '12V 200Ah | Tubular IPS | 24 months warranty', 26500, 24500, 'Tubular', ['featured', 'best_seller', 'premium'],
                'Tubular plate battery built for IPS and inverter backup. Long, steady discharge for homes and shops that run fans, lights and a fridge through load shedding.'],
            ['pollo-supreme-hpd-225t', 'Pollo Supreme HPD-225T', 'ips-inverter-battery', '12V 225Ah | Tubular IPS | 24 months warranty', 29000, 27200, 'Tubular', ['premium', 'new_arrival'],
                'The largest Pollo Supreme tubular IPS battery in the HPD line. Pick it for bigger IPS setups or longer backup time.'],
            ['nexcell-hpd-225t', 'Nexcell HPD-225T', 'ips-inverter-battery', '12V 225Ah | Tubular IPS | 24 months warranty', 28500, 26800, 'Tubular', ['featured', 'new_arrival', 'premium'],
                'Nexcell tubular IPS battery, 225Ah. Deep cycle design for daily backup use in homes, offices and shops.'],
            ['pollo-supreme-ptb-250', 'Pollo Supreme PTB-250', 'ips-inverter-battery', '12V 230Ah | Tall Tubular | 30 months warranty', 33500, 31500, 'Tall Tubular', ['featured', 'premium', 'new_arrival'],
                'Tall tubular lead acid battery for IPS, UPS and inverters. Carries the longest warranty in the Pollo Supreme range.'],
            ['pollo-supreme-hpd-100', 'Pollo Supreme HPD-100', 'ips-inverter-battery', '12V 100Ah | Dry charged | 18 months warranty', 12500, 11500, 'Best Seller', ['featured', 'best_seller', 'wholesale'],
                'Dry charged, low maintenance 100Ah battery. A good fit for small IPS setups and everyday backup.'],
            ['pollo-supreme-hpd-130', 'Pollo Supreme HPD-130', 'ips-inverter-battery', '12V 130Ah | Dry charged | 18 months warranty', 15200, 14000, null, ['hot_deal', 'wholesale'],
                'Dry charged, low maintenance 130Ah battery for medium IPS loads.'],
            ['pollo-supreme-hpd-165', 'Pollo Supreme HPD-165', 'ips-inverter-battery', '12V 165Ah | Dry charged | 18 months warranty', 18800, 17500, null, ['wholesale'],
                'Dry charged, low maintenance 165Ah battery for longer backup on a standard IPS.'],
            ['pollo-supreme-hpd-200', 'Pollo Supreme HPD-200', 'ips-inverter-battery', '12V 200Ah | Dry charged | 18 months warranty', 21800, 20500, null, ['best_seller', 'wholesale'],
                'Dry charged, low maintenance 200Ah battery for large IPS loads.'],
            ['pollo-supreme-ns60l', 'Pollo Supreme NS60L', 'car-jeep-battery', '12V 45Ah | 13 plate | 12 months warranty', 8200, 7500, null, ['featured', 'hot_deal', 'best_seller'],
                'Heavy duty starting battery for private cars such as the Honda Civic and similar sedans. Dry charged and low maintenance.'],
            ['pollo-supreme-ns70', 'Pollo Supreme NS70', 'car-jeep-battery', '12V 65Ah | 13 plate | 12 months warranty', 11200, 10500, 'Best Seller', ['featured', 'best_seller'],
                'Heavy duty battery for private cars, jeeps and micro buses. Dry charged and low maintenance.'],
            ['pollo-supreme-nx-120-7', 'Pollo Supreme NX 120-7', 'car-jeep-battery', '12V 80Ah | 17 plate | 12 months warranty', 14500, 13500, null, ['featured', 'premium'],
                'Heavy duty battery for jeeps and SUVs such as the Pajero and Land Cruiser Prado. Dry charged and low maintenance.'],
            ['pollo-supreme-psb-17', 'Pollo Supreme PSB-17', 'solar-battery', '12V 100Ah | 17 plate | 12 months warranty', 11800, 11000, null, ['hot_deal', 'wholesale'],
                'Dry charged, low maintenance 100Ah battery for small solar home systems.'],
            ['pollo-supreme-psb-21', 'Pollo Supreme PSB-21', 'solar-battery', '12V 130Ah | 21 plate | 12 months warranty', 14500, 13500, null, ['best_seller', 'wholesale'],
                'Dry charged, low maintenance 130Ah battery for solar home systems.'],
            ['pollo-supreme-psb-27', 'Pollo Supreme PSB-27', 'solar-battery', '12V 165Ah | 27 plate | 12 months warranty', 18200, 17000, null, ['featured', 'wholesale'],
                'Dry charged, low maintenance 165Ah battery for mid-size solar setups.'],
            ['pollo-supreme-psb-29', 'Pollo Supreme PSB-29', 'solar-battery', '12V 200Ah | 29 plate | 12 months warranty', 21500, 20000, 'New', ['new_arrival', 'wholesale'],
                'Dry charged, low maintenance 200Ah battery for larger solar setups.'],
            ['nexcell-6-dga-12v-235', 'Nexcell 6-DGA-12V-235', 'easy-bike-battery', '12V | Deep cycle | 6 months warranty', 16500, 15500, 'Best Seller', ['featured', 'best_seller', 'wholesale'],
                'Ultra high capacity lead acid rechargeable battery for easy bikes and other EVs. Deep cycle technology, vibration resistant and recyclable.'],
        ];

        foreach ($rows as $i => [$slug, $name, $catSlug, $specs, $regular, $sale, $badge, $flags, $about]) {
            $flagCols = array_fill_keys(array_keys(Product::FLAGS), false);
            foreach ($flags as $f) {
                $flagCols['is_'.$f] = true;
            }

            $product = Product::create($flagCols + [
                'category_id' => $cat[$catSlug],
                'name' => $name,
                'subtitle' => $specs,
                'slug' => $slug,
                'sku' => 'SF-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'short_description' => $about,
                'description' => $this->description($name, $specs, $about),
                'regular_price' => $regular,
                'sale_price' => $sale,
                'stock' => 40,
                'image' => 'images/sf/products/'.$slug.'.jpg',
                'badge' => $badge,
                'is_active' => true,
            ]);

            foreach (['-2', '-3'] as $n => $suffix) {
                $path = 'images/sf/products/'.$slug.$suffix.'.jpg';
                if (is_file(public_path($path))) {
                    $product->images()->create(['path' => $path, 'sort_order' => $n + 1]);
                }
            }
        }
    }

    private function description(string $name, string $specs, string $about): string
    {
        $items = collect(explode('|', $specs))->map(fn ($s) => '<li>'.e(trim($s)).'</li>')->implode('');

        return '<p>'.e($about).'</p>'
            .'<h3>At a glance</h3><ul>'.$items.'</ul>'
            .'<h3>Before you buy</h3><p>Not sure which capacity fits your IPS, vehicle or solar setup? Call us with the model of your IPS or vehicle and we will suggest the right battery.</p>'
            .'<p>Warranty is handled by '.e(setting('site_name', 'SF Enterprise')).'. Keep your invoice, it is needed for a warranty claim.</p>';
    }

    private function sliders(): void
    {
        Slider::query()->delete();

        $slides = [
            ['Steady power|through every outage', 'Pollo Supreme tubular IPS batteries with up to 30 months warranty. Built for long backup in homes and shops.', 'images/sf/banners/banner-1.jpg', '/category/ips-inverter-battery'],
            ['Starts strong|every morning', 'Heavy duty car and jeep batteries, dry charged and low maintenance. NS60L, NS70 and NX 120-7 in stock.', 'images/sf/banners/banner-2.jpg', '/category/car-jeep-battery'],
            ['More trips|on a single charge', 'Nexcell deep cycle batteries for easy bikes. Vibration resistant, made for daily runs on Bangladesh roads.', 'images/sf/banners/banner-3.jpg', '/category/easy-bike-battery'],
        ];

        foreach ($slides as $i => [$title, $subtitle, $image, $link]) {
            Slider::create(compact('title', 'subtitle', 'image', 'link') + ['sort_order' => $i, 'is_active' => true]);
        }
    }

    private function aboutPage(): void
    {
        Page::updateOrCreate(['slug' => 'about-us'], [
            'title' => 'About Us',
            'show_in_footer' => true,
            'is_active' => true,
            'content' => '<h2>SF Enterprise</h2><p>SF Enterprise is a battery marketer based in Arambagh, Dhaka. We market Pollo Supreme and Nexcell batteries for IPS and inverters, cars and jeeps, solar home systems and easy bikes.</p><h3>What we offer</h3><ul><li>Tubular IPS batteries with up to 30 months warranty</li><li>Dry charged, low maintenance car and jeep batteries</li><li>Solar batteries from 100Ah to 200Ah</li><li>Deep cycle easy bike batteries</li><li>Dealer pricing for shops, garages and installers</li></ul><p>Call us before you buy if you are not sure which battery fits. We will match the capacity to your IPS, vehicle or solar setup.</p>',
        ]);
    }
}
