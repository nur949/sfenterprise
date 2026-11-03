<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->get();

        $featuredCats = Category::where('is_active', true)->where('is_featured', true)
            ->with('parent')->orderBy('sort_order')->take(10)->get();
        if ($featuredCats->isEmpty()) {
            $featuredCats = Category::whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->take(10)->get();
        }

        // Category tiles: the photo is a real product from the category, and the link pins
        // that product to the top of the category page (?top=id).
        $catTiles = $featuredCats->map(function ($cat) {
            $ids = $cat->familyIds();
            $cover = Product::where('is_active', true)->whereIn('category_id', $ids)
                ->orderByDesc('is_featured')->orderByDesc('is_best_seller')->orderByDesc('views')->first();
            $fallback = collect([$cat->image, $cat->banner, 'images/brand/favicon.png'])
                ->first(fn ($p) => $p && is_file(public_path($p)));

            return [
                'cat' => $cat,
                'count' => Product::where('is_active', true)->whereIn('category_id', $ids)->count(),
                'image' => $cover ? $cover->image_url : asset($fallback ?: 'images/brand/favicon.png'),
                'url' => route('category', $cat->slug).($cover ? '?top='.$cover->id : ''),
            ];
        });

        $pick = fn (string $flag, int $n) => Product::listed()->where($flag, true)->latest('id')->take($n)->get();

        // Featured slider: featured products first, topped up with best sellers to 12.
        $featured = Product::listed()->where('is_featured', true)->orderBy('id')->take(12)->get();
        if ($featured->count() < 12) {
            $featured = $featured->concat(
                Product::listed()->where('is_best_seller', true)->whereNotIn('id', $featured->pluck('id'))
                    ->orderByDesc('views')->take(12 - $featured->count())->get()
            );
        }
        $flashSale = $pick('is_flash_sale', 12);
        $newArrivals = $pick('is_new_arrival', 12);
        $bestSellers = $pick('is_best_seller', 12);
        $premium = $pick('is_premium', 4);

        // "Batteries by use" tabs: each top-level category with products, featured ones first.
        $useTabs = Category::menu()->map(function ($cat) {
            $cat->setRelation('showcase', Product::listed()->whereIn('category_id', $cat->familyIds())
                ->orderByDesc('is_featured')->orderBy('id')->take(10)->get());

            return $cat;
        })->filter(fn ($c) => $c->showcase->isNotEmpty())->values();

        // Featured comparisons: in each category, pair a battery with the closest capacity from another brand
        // (or the next size up from the same brand), so the pair is a real choice a buyer weighs.
        $comparisons = collect();
        foreach ($useTabs as $cat) {
            $pool = $cat->showcase->sortBy('capacity_ah')->values();
            $used = [];
            $perCategory = 0;
            foreach ($pool as $a) {
                if (isset($used[$a->id])) {
                    continue;
                }
                $b = $pool->reject(fn ($p) => $p->id === $a->id || isset($used[$p->id]))
                    ->sortBy(fn ($p) => [$p->brand === $a->brand ? 1 : 0, abs((int) $p->capacity_ah - (int) $a->capacity_ah)])
                    ->first();
                if (! $b) {
                    break;
                }
                $used[$a->id] = $used[$b->id] = true;
                $comparisons->push([$a, $b]);
                if (++$perCategory >= 2) {
                    break;
                }
                if ($comparisons->count() >= 6) {
                    break 2;
                }
            }
        }

        $galleryPhotos = \App\Models\GalleryPhoto::listed()->take(10)->get(['id', 'thumb', 'caption']);
        $giftPhotos = \App\Models\GalleryPhoto::listed()->where('album', 'gift')->take(10)->get(['id', 'thumb', 'caption']);
        // Real customer feedback only: reviews the admin has approved, newest first.
        $feedback = \App\Models\Review::with('product:id,name,slug')
            ->where('is_approved', true)->whereNotNull('comment')->where('comment', '!=', '')
            ->latest()->take(6)->get(['id', 'product_id', 'customer_name', 'rating', 'comment', 'created_at']);

        return view('front.home', compact('sliders', 'featuredCats', 'catTiles', 'featured', 'flashSale', 'newArrivals', 'bestSellers', 'premium', 'useTabs', 'comparisons', 'galleryPhotos', 'giftPhotos', 'feedback'));
    }
}
