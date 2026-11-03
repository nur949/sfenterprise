<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use App\Support\ImageHash;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $photos = GalleryPhoto::orderBy('sort_order')->orderByDesc('id')->paginate(48);

        return view('admin.gallery.index', compact('photos'));
    }

    /** Upload several photos at once; a picture the gallery already has is skipped and reported. */
    public function store(Request $request)
    {
        $request->validate([
            'photos' => 'required|array|max:20',
            'photos.*' => 'required|file|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:10240|dimensions:min_width=400,min_height=300',
        ]);

        $added = 0;
        $skipped = [];
        foreach ($request->file('photos') as $file) {
            if ($this->saveImage($file)) {
                $added++;
            } else {
                $skipped[] = $file->getClientOriginalName();
            }
        }

        $message = $added.' '.Str::plural('photo', $added).' added.';
        if ($skipped) {
            $message .= ' Already in the gallery, skipped: '.implode(', ', $skipped).'.';
        }

        return redirect()->route('admin.gallery.index')->with($added ? 'success' : 'error', $message);
    }

    public function update(Request $request, GalleryPhoto $gallery)
    {
        $data = $request->validate([
            'caption' => 'nullable|string|max:150',
            'sort_order' => 'nullable|integer|min:0|max:65000',
            'album' => ['nullable', 'in:'.implode(',', array_keys(GalleryPhoto::ALBUMS))],
        ]);
        $gallery->update([
            'caption' => $data['caption'] ?? null,
            'album' => $data['album'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? $gallery->sort_order),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Photo updated.');
    }

    public function destroy(GalleryPhoto $gallery)
    {
        foreach ([$gallery->image, $gallery->thumb] as $path) {
            if (str_starts_with($path, 'images/sf/gallery/') && is_file(public_path($path))) {
                unlink(public_path($path));
            }
        }
        $gallery->delete();

        return back()->with('success', 'Photo deleted.');
    }

    /** Re-encode to WebP (the uploaded file itself is never stored) and record its hash. False for a duplicate. */
    private function saveImage(UploadedFile $file): bool
    {
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src) {
            return false;
        }
        $hash = ImageHash::dhash($src);
        if (GalleryPhoto::findSamePicture($hash)) {
            return false;
        }

        [$w, $h] = [imagesx($src), imagesy($src)];
        $name = Str::random(24).'.webp';
        $dir = public_path('images/sf/gallery');
        if (! is_dir("$dir/thumbs")) {
            mkdir("$dir/thumbs", 0755, true);
        }

        $scale = min(1, 1600 / max($w, $h));
        [$fw, $fh] = [(int) round($w * $scale), (int) round($h * $scale)];
        $full = imagecreatetruecolor($fw, $fh);
        imagecopyresampled($full, $src, 0, 0, 0, 0, $fw, $fh, $w, $h);
        imagewebp($full, "$dir/$name", 78);

        $th = (int) round($h * 640 / $w);
        $thumb = imagecreatetruecolor(640, $th);
        imagecopyresampled($thumb, $src, 0, 0, 0, 0, 640, $th, $w, $h);
        imagewebp($thumb, "$dir/thumbs/$name", 72);

        // New uploads show first.
        GalleryPhoto::create([
            'image' => "images/sf/gallery/$name",
            'thumb' => "images/sf/gallery/thumbs/$name",
            'width' => $fw,
            'height' => $fh,
            'hash' => $hash,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        return true;
    }
}
