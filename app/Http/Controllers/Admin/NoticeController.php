<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::orderByDesc('is_pinned')->orderByDesc('published_at')->orderByDesc('id')->paginate(30);

        return view('admin.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notices.form', ['notice' => new Notice(['is_active' => true, 'published_at' => now()])]);
    }

    public function store(Request $request)
    {
        $notice = new Notice;
        $notice->fill($this->validated($request, $notice))->save();

        return redirect()->route('admin.notices.index')->with('success', 'Notice published.');
    }

    public function edit(Notice $notice)
    {
        return view('admin.notices.form', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $notice->update($this->validated($request, $notice));

        return redirect()->route('admin.notices.index')->with('success', 'Notice updated.');
    }

    public function destroy(Notice $notice)
    {
        $this->deleteAttachment($notice);
        $notice->delete();

        return back()->with('success', 'Notice deleted.');
    }

    private function validated(Request $request, Notice $notice): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'body' => 'nullable|string|max:10000',
            'published_at' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|mimetypes:application/pdf,image/jpeg,image/png,image/webp|max:5120',
        ]);

        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['is_active'] = $request->boolean('is_active');
        // The form shows Dhaka time; store it as a real instant.
        $data['published_at'] = isset($data['published_at']) ? Carbon::parse($data['published_at'], 'Asia/Dhaka') : now();
        if (! $notice->exists || $notice->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $notice->id);
        }

        if ($request->hasFile('attachment')) {
            $this->deleteAttachment($notice);
            $file = $request->file('attachment');
            $name = Str::random(24).'.'.strtolower($file->getClientOriginalExtension());
            $file->move(public_path('uploads/notices'), $name);
            $data['attachment'] = 'uploads/notices/'.$name;
            $data['attachment_name'] = Str::limit($file->getClientOriginalName(), 140, '');
        } elseif ($request->boolean('remove_attachment')) {
            $this->deleteAttachment($notice);
            $data['attachment'] = null;
            $data['attachment_name'] = null;
        }

        return $data;
    }

    private function deleteAttachment(Notice $notice): void
    {
        if ($notice->attachment && str_starts_with($notice->attachment, 'uploads/notices/') && is_file(public_path($notice->attachment))) {
            unlink(public_path($notice->attachment));
        }
    }

    private function uniqueSlug(string $title, ?int $ignoreId): string
    {
        $base = Str::slug($title) ?: 'notice';
        $slug = $base;
        for ($i = 2; Notice::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
