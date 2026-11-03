<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EmploymentType;
use App\Http\Controllers\Controller;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JobPostController extends Controller
{
    public function index()
    {
        $jobs = JobPost::withCount('applications')->latest('id')->paginate(30);

        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.jobs.form', ['job' => new JobPost(['is_active' => true, 'employment_type' => EmploymentType::FullTime])]);
    }

    public function store(Request $request)
    {
        JobPost::create($this->validated($request));

        return redirect()->route('admin.jobs.index')->with('success', 'Job circular published.');
    }

    public function edit(JobPost $job)
    {
        return view('admin.jobs.form', compact('job'));
    }

    public function update(Request $request, JobPost $job)
    {
        $job->update($this->validated($request, $job));

        return redirect()->route('admin.jobs.index')->with('success', 'Job circular updated.');
    }

    public function destroy(JobPost $job)
    {
        // Applications stay (their job link is cleared by the foreign key) so CVs are not lost.
        $job->delete();

        return back()->with('success', 'Job circular deleted. Its applications are kept.');
    }

    private function validated(Request $request, ?JobPost $job = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'department' => 'nullable|string|max:100',
            'location' => 'required|string|max:120',
            'employment_type' => ['required', Rule::enum(EmploymentType::class)],
            'vacancies' => 'nullable|integer|min:1|max:999',
            'salary' => 'nullable|string|max:100',
            'experience' => 'nullable|string|max:100',
            'deadline' => 'nullable|date',
            'summary' => 'nullable|string|max:2000',
            'responsibilities' => 'nullable|string|max:5000',
            'requirements' => 'nullable|string|max:5000',
            'benefits' => 'nullable|string|max:3000',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        if (! $job || $job->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $job?->id);
        }

        return $data;
    }

    private function uniqueSlug(string $title, ?int $ignoreId): string
    {
        $base = Str::slug($title) ?: 'job';
        $slug = $base;
        for ($i = 2; JobPost::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
