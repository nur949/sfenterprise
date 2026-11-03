<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DealerApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\DealerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DealerApplicationController extends Controller
{
    public function index(Request $request)
    {
        $status = DealerApplicationStatus::tryFrom((string) $request->query('status'));
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 60));

        $applications = DealerApplication::query()
            ->select(['id', 'business_name', 'business_address', 'owner_name', 'phone', 'status', 'created_at'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('business_name', 'like', "%{$q}%")
                ->orWhere('owner_name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")->orWhere('business_address', 'like', "%{$q}%")))
            ->latest()->paginate(30)->withQueryString();

        $counts = DealerApplication::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.dealer-applications.index', compact('applications', 'counts', 'status', 'q'));
    }

    public function show(DealerApplication $dealerApplication)
    {
        if ($dealerApplication->status === DealerApplicationStatus::New) {
            $dealerApplication->update(['status' => DealerApplicationStatus::Reviewed]);
        }

        return view('admin.dealer-applications.show', ['application' => $dealerApplication]);
    }

    public function update(Request $request, DealerApplication $dealerApplication)
    {
        $data = $request->validate(['status' => ['required', Rule::enum(DealerApplicationStatus::class)]]);
        $dealerApplication->update($data);

        return back()->with('success', 'Status updated.');
    }

    public function destroy(DealerApplication $dealerApplication)
    {
        $dealerApplication->delete();

        return redirect()->route('admin.dealer-applications.index')->with('success', 'Application and its documents deleted.');
    }

    /** Documents are on the private disk; only signed-in admins with the Dealers section can open them. */
    public function file(DealerApplication $dealerApplication, string $document)
    {
        $column = $document.'_path';
        abort_unless(array_key_exists($column, DealerApplication::FILES), 404);

        $path = $dealerApplication->{$column};
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $name = str($dealerApplication->business_name)->slug().'-'.$document.'.'.pathinfo($path, PATHINFO_EXTENSION);

        return Storage::disk('local')->response($path, $name, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
