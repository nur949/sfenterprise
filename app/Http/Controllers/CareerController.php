<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Enums\ApplicationType;
use App\Http\Requests\JobApplicationRequest;
use App\Mail\JobApplicationReceived;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Support\MailSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class CareerController extends Controller
{
    public function index()
    {
        $jobs = JobPost::open()->get();

        return view('front.careers.index', compact('jobs'));
    }

    public function show(JobPost $job)
    {
        abort_unless($job->is_active, 404);

        return view('front.careers.show', compact('job'));
    }

    public function apply(JobApplicationRequest $request, JobPost $job)
    {
        abort_unless($job->isOpen(), 404);

        $this->store($request, ApplicationType::JobForm, $job);

        return redirect()->route('careers.show', $job)->with('applied', true)
            ->with('success', 'Thank you, your application has been submitted.');
    }

    public function dropCv(JobApplicationRequest $request)
    {
        $this->store($request, ApplicationType::CvDrop);

        return redirect()->to(route('careers').'#cv-drop')->with('cv_dropped', true)
            ->with('success', 'Thank you, your CV has been received.');
    }

    private function store(JobApplicationRequest $request, ApplicationType $type, ?JobPost $job = null): JobApplication
    {
        $data = $request->safe()->except(['cv', 'website', 'agree']);
        $file = $request->file('cv');
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->storeAs('cvs/'.now()->format('Y/m'), Str::random(32).'.'.$ext, 'local');

        $application = JobApplication::create($data + [
            'job_post_id' => $job?->id,
            'type' => $type,
            'position' => $job?->title ?? $data['position'],
            'cv_path' => $path,
            'cv_name' => Str::slug($data['name']).'-cv.'.$ext,
            'status' => ApplicationStatus::New,
            'ip' => $request->ip(),
        ]);

        $this->mail($application);

        return $application;
    }

    /** The application is already saved; a mail failure is logged and shown in the admin, not to the applicant. */
    private function mail(JobApplication $application): void
    {
        $inbox = MailSettings::careersInbox();
        if (! $inbox || ! MailSettings::apply()) {
            return;
        }

        try {
            Mail::to($inbox)->send(new JobApplicationReceived($application));
            $application->forceFill(['mailed_at' => now()])->save();
        } catch (Throwable $e) {
            Log::warning('Job application mail failed', ['application' => $application->id, 'error' => $e->getMessage()]);
        }
    }
}
