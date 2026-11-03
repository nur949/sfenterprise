<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public const PRICE_RANGES = [
        [0, 10000, 'Under 10,000'],
        [10000, 15000, '10,000 - 15,000'],
        [15000, 20000, '15,000 - 20,000'],
        [20000, 30000, '20,000 - 30,000'],
        [30000, null, '30,000+'],
    ];

    public const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

    /** Capacity filter: query value => [min Ah, max Ah or null, label]. */
    public const CAPACITY_RANGES = [
        '0-60' => [0, 60, 'Up to 60Ah'],
        '61-100' => [61, 100, '61 - 100Ah'],
        '101-150' => [101, 150, '101 - 150Ah'],
        '151-200' => [151, 200, '151 - 200Ah'],
        '201-plus' => [201, null, 'Over 200Ah'],
    ];

    public function category(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->with('parent')->firstOrFail();

        // A sub-category shares its parent's sidebar so shoppers can hop between siblings.
        $root = $category->parent ?: $category;
        $filterCats = $root->activeChildren;

        $base = Product::listed()->whereIn('category_id', $category->familyIds());

        return $this->listing($request, $base, [
            'title' => $category->name,
            'eyebrow' => $root->id === $category->id ? 'Shop by Category' : $root->name,
            'heroTitle' => 'Discover|'.$category->name,
            'blurb' => 'Top brands, best prices and genuine products in '.$category->name.'. Delivered fast across Bangladesh.',
            'banner' => $category->banner ?: 'images/brand/favicon.png',
            'icon' => $category->icon_key,
            'rootLabel' => $root->name,
            'rootUrl' => route('category', $root->slug),
            'filterCats' => $filterCats,
            'activeCat' => $category->id === $root->id ? null : $category->slug,
            'catMode' => 'link',
            'category' => $category,
        ]);
    }

    public function collection(Request $request, string $slug)
    {
        abort_unless(isset(Product::COLLECTIONS[$slug]), 404);
        if ($slug === 'wholesale' && ! dealers_enabled()) {
            return response()->view('front.dealers-off');
        }
        [$flag, $title, $blurb, $heroTitle, $banner, $icon] = Product::COLLECTIONS[$slug];

        $base = Product::listed()->where($flag, true);

        $activeCat = null;
        if ($request->filled('cat') && ($cat = Category::where('slug', $request->query('cat'))->first())) {
            $base->whereIn('category_id', $cat->familyIds());
            $activeCat = $cat->slug;
        }

        return $this->listing($request, $base, [
            'title' => $title,
            'eyebrow' => $title,
            'heroTitle' => $heroTitle,
            'blurb' => $blurb,
            'banner' => $banner,
            'icon' => $icon,
            'rootLabel' => $title,
            'rootUrl' => route('collection', $slug),
            'filterCats' => Category::menu(),
            'activeCat' => $activeCat,
            'catMode' => 'filter',
            'collection' => $slug,
        ]);
    }

    public function wishlist(Request $request)
    {
        $base = Product::listed()->whereIn('id', wishlist_ids() ?: [0]);

        return $this->listing($request, $base, [
            'title' => 'My Wishlist',
            'eyebrow' => 'Saved for Later',
            'heroTitle' => 'Your|Wishlist',
            'blurb' => 'Products you have saved. Add them to your cart whenever you are ready.',
            'banner' => 'images/brand/favicon.png',
            'icon' => 'heart',
            'rootLabel' => 'Wishlist',
            'rootUrl' => route('wishlist'),
            'filterCats' => Category::menu(),
            'activeCat' => null,
            'catMode' => 'link',
        ]);
    }

    public function toggleWishlist(Request $request, Product $product)
    {
        $ids = wishlist_ids();
        $added = ! in_array($product->id, $ids, true);
        $ids = $added ? [...$ids, $product->id] : array_values(array_diff($ids, [$product->id]));
        session(['wishlist' => $ids]);

        if ($request->expectsJson()) {
            return response()->json(['added' => $added, 'count' => count($ids)]);
        }

        return back()->with('success', $added ? 'Added to your wishlist.' : 'Removed from your wishlist.');
    }

    public function categories()
    {
        return view('front.categories', ['menu' => Category::menu()]);
    }

    /** Shared grid page for categories and collections: sidebar filters, sort, pagination. */
    private function listing(Request $request, $base, array $ctx)
    {
        $priceExpr = DB::raw('COALESCE(sale_price, regular_price)');
        $maxPrice = (int) ceil(((clone $base)->max($priceExpr) ?: 0) / 1000) * 1000;

        $query = clone $base;

        $min = $request->filled('min') ? (float) $request->query('min') : null;
        $max = $request->filled('max') ? (float) $request->query('max') : null;
        if ($min !== null) {
            $query->where($priceExpr, '>=', $min);
        }
        if ($max !== null) {
            $query->where($priceExpr, '<=', $max);
        }
        if ($request->filled('size')) {
            $query->whereJsonContains('sizes', (string) $request->query('size'));
        }
        // Brand and capacity values are matched against known lists, never passed through raw.
        $brands = (clone $base)->select('brand')->whereNotNull('brand')->reorder('brand')->distinct()->pluck('brand');
        if ($request->filled('brand') && $brands->contains($request->query('brand'))) {
            $query->where('brand', $request->query('brand'));
        }
        if (($range = self::CAPACITY_RANGES[(string) $request->query('ah')] ?? null) !== null) {
            $query->where('capacity_ah', '>=', $range[0]);
            if ($range[1] !== null) {
                $query->where('capacity_ah', '<=', $range[1]);
            }
        }
        if ($request->filled('color')) {
            $query->whereJsonContains('colors', (string) $request->query('color'));
        }

        // A product picked from the homepage category tile is shown first.
        if (($top = (int) $request->query('top')) > 0) {
            $query->orderByRaw('CASE WHEN products.id = ? THEN 0 ELSE 1 END', [$top]);
        }

        match ($request->query('sort')) {
            'price_asc' => $query->orderBy($priceExpr),
            'price_desc' => $query->orderByDesc($priceExpr),
            'capacity' => $query->orderBy('capacity_ah'),
            'popular' => $query->orderByDesc('views'),
            'rating' => $query->orderByDesc('approved_reviews_avg_rating'),
            default => $query->latest('id'),
        };

        $products = $query->paginate(24)->withQueryString();

        // Colour swatches offered in the sidebar come from the products in this listing.
        $colors = (clone $base)->pluck('colors')->flatten()->filter()->unique()->take(10)->values();

        return view('front.listing', $ctx + [
            'products' => $products,
            'maxPrice' => max($maxPrice, 1000),
            'colors' => $colors,
            'priceRanges' => self::PRICE_RANGES,
            'sizes' => self::SIZES,
            'brands' => $brands,
            'capacityRanges' => self::CAPACITY_RANGES,
        ]);
    }

    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->with('category')->firstOrFail();
        $product->increment('views');
        $related = Product::listed()->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(12)->get();
        $reviews = $product->approvedReviews()->latest()->get();

        return view('front.product', compact('product', 'related', 'reviews'));
    }

    /** Side by side battery comparison: up to three products picked by slug (?p[]=a&p[]=b). */
    public function compare(Request $request)
    {
        $slugs = collect((array) $request->query('p', []))
            ->filter(fn ($s) => is_string($s) && $s !== '')->unique()->take(3)->values();
        $picked = Product::listed()->whereIn('slug', $slugs)->get()
            ->sortBy(fn ($p) => $slugs->search($p->slug))->values();

        $choices = Product::where('is_active', true)->with('category:id,name')
            ->orderBy('category_id')->orderBy('name')->get(['id', 'slug', 'name', 'category_id'])
            ->groupBy(fn ($p) => $p->category->name ?? 'Other');

        // Union of spec labels so every product lines up row by row.
        $labels = $picked->flatMap(fn ($p) => array_keys($p->specRows()))->unique()->values();

        return view('front.compare', compact('picked', 'choices', 'labels', 'slugs'));
    }

    public function hotDeals()
    {
        return redirect()->route('collection', 'deals', 301);
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $products = Product::listed()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('subtitle', 'like', "%{$q}%")))
            ->latest()->paginate(24)->withQueryString();

        // Header live search: a few matches as JSON.
        if ($request->expectsJson()) {
            return response()->json([
                'total' => $products->total(),
                'items' => $products->getCollection()->take(6)->map(fn (Product $p) => [
                    'name' => $p->name,
                    'spec' => $p->subtitle,
                    'price' => bdt($p->price),
                    'url' => route('product', $p->slug),
                    'image' => $p->image_url,
                ])->values(),
            ]);
        }

        return view('front.search', compact('products', 'q'));
    }

    public function storeReview(Request $request, Product $product)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        Review::create($data + ['product_id' => $product->id]);

        $message = 'Thanks! Your review will appear once it is approved.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }
}
