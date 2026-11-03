<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        // Only known albums are accepted as a filter.
        $album = array_key_exists((string) $request->query('album'), GalleryPhoto::ALBUMS) ? $request->query('album') : null;

        $photos = GalleryPhoto::listed()
            ->when($album, fn ($query) => $query->where('album', $album))
            ->get(['id', 'image', 'thumb', 'caption', 'width', 'height']);

        $albums = collect(GalleryPhoto::ALBUMS)
            ->filter(fn ($label, $key) => GalleryPhoto::where('is_active', true)->where('album', $key)->exists());

        return view('front.gallery', compact('photos', 'album', 'albums'));
    }
}
