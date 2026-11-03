<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 80));
        $categoryId = $request->query('category');

        $products = Product::with('category')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('sku', 'like', "%{$q}%")
                ->orWhere('brand', 'like', "%{$q}%")))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'q', 'categoryId'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', ['product' => new Product, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $this->uploadImage($request) ?? null;

        $product = Product::create($data);
        $added = $this->uploadGallery($request, $product);

        // No cover picked but gallery images given — promote the first one.
        if (! $product->image && $added > 0) {
            $product->update(['image' => $product->images()->first()->path]);
        }

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $product->load('images');

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        if ($img = $this->uploadImage($request)) {
            $data['image'] = $img;
        }

        $product->update($data);
        $this->uploadGallery($request, $product);

        if (! $product->image && $product->images()->exists()) {
            $product->update(['image' => $product->images()->first()->path]);
        }

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product updated.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        $file = public_path($image->path);
        if (is_file($file)) {
            @unlink($file);
        }
        $image->delete();

        return back()->with('success', 'Image removed.');
    }

    public function makeCover(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        $oldCover = $product->image;
        $product->update(['image' => $image->path]);

        // The image being promoted leaves the gallery; the old cover joins it.
        $image->delete();
        if ($oldCover) {
            $product->images()->create(['path' => $oldCover, 'sort_order' => 0]);
        }

        return back()->with('success', 'Cover image updated.');
    }

    private function uploadGallery(Request $request, Product $product): int
    {
        if (! $request->hasFile('gallery')) {
            return 0;
        }

        $request->validate([
            'gallery' => 'array|max:10',
            'gallery.*' => 'image|max:4096',
        ]);

        $count = 0;
        $next = (int) $product->images()->max('sort_order');

        foreach ($request->file('gallery') as $file) {
            $name = Str::random(20).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $name);
            $product->images()->create(['path' => 'uploads/'.$name, 'sort_order' => ++$next]);
            $count++;
        }

        return $count;
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    private function validated(Request $request): array
    {
        $flags = [];
        foreach (array_keys(Product::FLAGS) as $flag) {
            $flags[$flag] = $request->boolean($flag);
        }

        // Comma separated inputs become JSON arrays: "#111827, #f8fafc" / "S, M, L".
        $list = fn (string $key) => array_values(array_filter(array_map('trim', explode(',', (string) $request->input($key))))) ?: null;

        return $flags + [
            'colors' => $list('colors'),
            'sizes' => array_map('strtoupper', $list('sizes') ?? []) ?: null,
        ] + $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'video_url' => ['nullable', 'string', 'max:500', 'regex:~(youtube\.com|youtu\.be|vimeo\.com|\.(mp4|webm|ogg)(\?.*)?$)~i'],
            'badge' => 'nullable|string|max:30',
            'sku' => 'nullable|string|max:50',
            'short_description' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'usage_guide' => 'nullable|string|max:20000',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:regular_price',
            'dealer_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
            'brand' => 'nullable|string|max:60',
            'series' => 'nullable|string|max:80',
            'voltage' => 'nullable|integer|min:1|max:1000',
            'capacity_ah' => 'nullable|integer|min:1|max:5000',
            'plates' => 'nullable|integer|min:1|max:255',
            'technology' => 'nullable|string|max:40',
            'warranty_months' => 'nullable|integer|min:0|max:255',
            'terminal_layout' => 'nullable|string|max:30',
            'cca' => 'nullable|integer|min:1|max:5000',
            'length_mm' => 'nullable|integer|min:1|max:5000',
            'width_mm' => 'nullable|integer|min:1|max:5000',
            'height_mm' => 'nullable|integer|min:1|max:5000',
            'weight_kg' => 'nullable|numeric|min:0|max:9999',
            'recommended_for' => 'nullable|string|max:255',
            'exchange_discount' => 'nullable|numeric|min:0',
            'acid_fill_price' => 'nullable|numeric|min:0',
            'install_price' => 'nullable|numeric|min:0',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'dry_charged' => $request->boolean('dry_charged'),
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug(Str::ascii($name)) ?: 'product';
        $slug = $base;
        $n = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$n);
        }

        return $slug;
    }

    private function uploadImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $request->validate(['image' => 'image|max:4096']);
        $file = $request->file('image');
        $name = Str::random(20).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $name);

        return 'uploads/'.$name;
    }
}
