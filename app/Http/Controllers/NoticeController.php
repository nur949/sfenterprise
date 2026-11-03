<?php

namespace App\Http\Controllers;

use App\Models\Notice;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::listed()->paginate(20);

        return view('front.notices.index', compact('notices'));
    }

    public function show(Notice $notice)
    {
        abort_unless($notice->is_active && ($notice->published_at === null || $notice->published_at->isPast()), 404);

        $recent = Notice::listed()->whereKeyNot($notice->id)->take(5)->get(['id', 'title', 'slug', 'published_at', 'created_at']);

        return view('front.notices.show', compact('notice', 'recent'));
    }
}
