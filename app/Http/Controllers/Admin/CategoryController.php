<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->with('parent')
            ->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, sort_order')
            ->paginate(30);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category, 'parents' => $this->parents()]);
    }

    private function parents()
    {
        return Category::whereNull('parent_id')->orderBy('sort_order')->get();
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $base = Str::slug(Str::ascii($data['name'])) ?: 'category';
        $slug = $base;
        $n = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$n);
        }
        $data['slug'] = $slug;
        $data['image'] = $this->uploadImage($request);

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', ['category' => $category, 'parents' => $this->parents()->where('id', '!=', $category->id)]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request);
        if ($img = $this->uploadImage($request)) {
            $data['image'] = $img;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Category deleted (products under it removed too).');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:40',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        // Only two levels: a category cannot be its own parent.
        if ($request->route('category') && (int) ($data['parent_id'] ?? 0) === $request->route('category')->id) {
            $data['parent_id'] = null;
        }

        return ['is_active' => $request->boolean('is_active'), 'is_featured' => $request->boolean('is_featured')] + $data;
    }

    private function uploadImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $request->validate(['image' => 'file|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120|dimensions:min_width=300,min_height=300']);

        // Re-encode to WebP so every category picture is light and the uploaded file itself is never stored.
        $src = @imagecreatefromstring((string) file_get_contents($request->file('image')->getRealPath()));
        if (! $src) {
            throw ValidationException::withMessages(['image' => 'This picture could not be read. Try a JPG or PNG.']);
        }
        [$w, $h] = [imagesx($src), imagesy($src)];
        $scale = min(1, 1000 / max($w, $h));
        [$fw, $fh] = [(int) round($w * $scale), (int) round($h * $scale)];
        $out = imagecreatetruecolor($fw, $fh);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagecopyresampled($out, $src, 0, 0, 0, 0, $fw, $fh, $w, $h);
        $name = Str::random(20).'.webp';
        if (! is_dir(public_path('uploads'))) {
            mkdir(public_path('uploads'), 0755, true);
        }
        imagewebp($out, public_path('uploads/'.$name), 82);

        return 'uploads/'.$name;
    }
}
