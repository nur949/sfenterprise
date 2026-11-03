<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\Leadership;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('front.page', compact('page'));
    }

    public function leadership()
    {
        return view('front.leadership', ['leaders' => Leadership::all()]);
    }
}
