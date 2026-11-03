<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EditorController extends Controller
{
    // Image drops/uploads from the rich text editor land here.
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:4096',
        ]);

        $file = $request->file('file');
        $name = Str::random(24).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $name);

        return response()->json(['location' => asset('uploads/'.$name)]);
    }
}
