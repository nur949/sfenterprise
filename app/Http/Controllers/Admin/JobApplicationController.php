<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Enums\ApplicationType;
use App\Http\Controllers\Controller;
use App\Mail\JobApplicationReceived;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Support\MailSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class JobApplicationController extends Controller
{
    public function index(Request $request)
    {
        $status = ApplicationStatus::tryFrom((string) $request->query('status'));
        $type = ApplicationType::tryFrom((string) $request->query('type'));
        $jobId = $request->integer('job') ?: null;
        $q = trim((string) $request->query('q', ''));

        $applications = JobApplication::with('jobPost:id,title')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($jobId, fn ($query) => $query->where('job_post_id', $jobId))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('position', 'like', "%{$q}%")))
            ->latest()->paginate(30)->withQueryString();

        $jobs = JobPost::orderByDesc('id')->get(['id', 'title']);
        $counts = JobApplication::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.applications.index', compact('applications', 'jobs', 'counts', 'status', 'type', 'jobId', 'q'));
    }

    public function show(JobApplication $application)
    {
        if ($application->status === ApplicationStatus::New) {
            $application->update(['status' => ApplicationStatus::Reviewed]);
        }

        return view('admin.applications.show', compact('application'));
    }

    public function update(Request $request, JobApplication $application)
    {
        $data = $request->validate(['status' => ['required', Rule::enum(ApplicationStatus::class)]]);
        $application->update($data);

        return back()->with('success', 'Status updated.');
    }

    public function destroy(JobApplication $application)
    {
        Storage::disk('local')->delete($application->cv_path);
        $application->delete();

        return redirect()->route('admin.applications.index')->with('success', 'Application deleted.');
    }

    /** CVs are on the private disk; only signed-in admins with this section can download them. */
    public function cv(JobApplication $application)
    {
        abort_unless(Storage::disk('local')->exists($application->cv_path), 404);

        return Storage::disk('local')->download($application->cv_path, $application->cv_name);
    }

    /** Send the application (with CV) to the careers inbox again, e.g. after fixing the mail settings. */
    public function resend(JobApplication $application)
    {
        $inbox = MailSettings::careersInbox();
        if (! $inbox || ! MailSettings::apply()) {
            return back()->with('error', 'Set up Admin > Settings > Mail first.');
        }

        try {
            Mail::to($inbox)->send(new JobApplicationReceived($application));
        } catch (Throwable $e) {
            return back()->with('error', 'Mail could not be sent: '.$e->getMessage());
        }
        $application->update(['mailed_at' => now()]);

        return back()->with('success', 'Sent to '.$inbox.'.');
    }
}
