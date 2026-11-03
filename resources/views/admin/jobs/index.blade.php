@extends('admin.layout')

@section('title', 'Job Circulars')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <h2 class="page-title">Job Circulars</h2>
      <div class="text-secondary">Shown on the public <a href="{{ route('careers') }}" target="_blank" rel="noopener">Careers</a> page.</div>
    </div>
    <div class="col-auto btn-list">
      <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-primary">Applications</a>
      <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">Add Circular</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Position</th><th>Type / Location</th><th>Deadline</th><th class="text-end">Applications</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($jobs as $job)
          <tr>
            <td><span class="fw-semibold">{{ $job->title }}</span>@if($job->department)<div class="text-secondary small">{{ $job->department }}</div>@endif</td>
            <td>{{ $job->employment_type->label() }}<div class="text-secondary small">{{ $job->location }}</div></td>
            <td class="text-nowrap">{{ $job->deadline?->format('d M Y') ?? 'Open' }}</td>
            <td class="text-end"><a href="{{ route('admin.applications.index', ['job' => $job->id]) }}">{{ $job->applications_count }}</a></td>
            <td>
              @if(! $job->is_active)<span class="badge bg-secondary-lt">Hidden</span>
              @elseif($job->isOpen())<span class="badge bg-green-lt">Open</span>
              @else<span class="badge bg-red-lt">Closed</span>@endif
            </td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Delete this circular? Applications are kept.')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">No job circulars yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $jobs->links() }}</div>
</div>
@endsection
