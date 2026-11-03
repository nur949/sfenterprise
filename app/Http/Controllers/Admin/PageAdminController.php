<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageAdminController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(20);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new Page]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $base = Str::slug(Str::ascii($data['title'])) ?: 'page';
        $slug = $base;
        $n = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$n);
        }
        $data['slug'] = $slug;

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $page->update($this->validated($request));

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return back()->with('success', 'Page deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'nullable|string',
            'show_in_footer' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]) + [
            'show_in_footer' => $request->boolean('show_in_footer'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
