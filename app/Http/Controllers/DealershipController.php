<?php

namespace App\Http\Controllers;

use App\Enums\DealerApplicationStatus;
use App\Http\Requests\DealerApplicationRequest;
use App\Mail\DealerApplicationReceived;
use App\Models\DealerApplication;
use App\Support\MailSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DealershipController extends Controller
{
    private const UPLOADS = ['photo' => 'photo_path', 'trade_license' => 'trade_license_path', 'nid' => 'nid_path'];

    public function create()
    {
        return view('front.dealership');
    }

    public function store(DealerApplicationRequest $request)
    {
        $dir = 'dealer-applications/'.now()->format('Y/m');
        $paths = [];

        try {
            foreach (self::UPLOADS as $input => $column) {
                $file = $request->file($input);
                $paths[$column] = $file->storeAs($dir, Str::random(32).'.'.$file->extension(), 'local');
            }

            $application = DealerApplication::create(
                $request->safe()->except(array_merge(array_keys(self::UPLOADS), ['website', 'agree'])) + $paths + [
                    'status' => DealerApplicationStatus::New,
                    'ip' => $request->ip(),
                ]
            );
        } catch (Throwable $e) {
            // Do not leave orphaned ID documents on disk when the record was not saved.
            Storage::disk('local')->delete(array_values($paths));
            throw $e;
        }

        $this->mail($application);

        return redirect()->to(route('dealership.apply').'#apply')->with('applied', true);
    }

    /** The application is already saved; a mail failure is logged, not shown to the applicant. */
    private function mail(DealerApplication $application): void
    {
        $inbox = MailSettings::dealershipInbox();
        if (! $inbox || ! MailSettings::apply()) {
            return;
        }

        try {
            Mail::to($inbox)->send(new DealerApplicationReceived($application));
            $application->forceFill(['mailed_at' => now()])->save();
        } catch (Throwable $e) {
            Log::warning('Dealer application mail failed', ['application' => $application->id, 'error' => $e->getMessage()]);
        }
    }
}
