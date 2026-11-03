@extends('admin.layout')

@section('title', 'Applications')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <h2 class="page-title">Applications</h2>
      <div class="text-secondary">Job applications and dropped CVs. @unless(\App\Support\MailSettings::configured())<a href="{{ route('admin.settings', 'mail') }}">Set up mail</a> to also receive them by email.@endunless</div>
    </div>
    <div class="col-auto"><a href="{{ route('admin.jobs.index') }}" class="btn btn-outline-primary">Job Circulars</a></div>
  </div>
</div>

<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" class="row g-2">
      <div class="col-md-3"><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Name, mobile, email or position"></div>
      <div class="col-md-3">
        <select name="job" class="form-select">
          <option value="">All circulars</option>
          @foreach($jobs as $j)<option value="{{ $j->id }}" @selected($jobId === $j->id)>{{ $j->title }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="type" class="form-select">
          <option value="">All types</option>
          @foreach(\App\Enums\ApplicationType::cases() as $t)<option value="{{ $t->value }}" @selected($type === $t)>{{ $t->label() }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select">
          <option value="">All statuses</option>
          @foreach(\App\Enums\ApplicationStatus::cases() as $s)<option value="{{ $s->value }}" @selected($status === $s)>{{ $s->label() }} ({{ $counts[$s->value] ?? 0 }})</option>@endforeach
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Applicant</th><th>Position</th><th>Type</th><th>Received</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($applications as $a)
          <tr>
            <td><a href="{{ route('admin.applications.show', $a) }}" class="fw-semibold">{{ $a->name }}</a><div class="text-secondary small">{{ $a->phone }}</div></td>
            <td>{{ $a->position }}</td>
            <td class="text-secondary">{{ $a->type->label() }}</td>
            <td class="text-secondary text-nowrap">{{ $a->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</td>
            <td><span class="badge bg-{{ $a->status->color() }}-lt">{{ $a->status->label() }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.applications.show', $a) }}" class="btn btn-sm btn-outline-primary">View</a>
                <a href="{{ route('admin.applications.cv', $a) }}" class="btn btn-sm btn-outline-secondary">CV</a>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">No applications yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $applications->links() }}</div>
</div>
@endsection
