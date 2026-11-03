@extends('admin.layout')

@section('title', 'Notice Board')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <h2 class="page-title">Notice Board</h2>
      <div class="text-secondary">Shown on the public <a href="{{ route('notices') }}" target="_blank" rel="noopener">Notice Board</a> and the home page notice strip.</div>
    </div>
    <div class="col-auto"><a href="{{ route('admin.notices.create') }}" class="btn btn-primary">Add Notice</a></div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Title</th><th>Published</th><th>File</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($notices as $notice)
          <tr>
            <td>
              @if($notice->is_pinned)<span class="badge bg-orange-lt me-1">Pinned</span>@endif
              <span class="fw-semibold">{{ $notice->title }}</span>
            </td>
            <td class="text-secondary text-nowrap">{{ $notice->date?->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</td>
            <td>@if($notice->attachment)<a href="{{ asset($notice->attachment) }}" target="_blank" rel="noopener">{{ $notice->isPdf() ? 'PDF' : 'Image' }}</a>@else<span class="text-secondary">-</span>@endif</td>
            <td><span class="badge bg-{{ $notice->is_active ? 'green' : 'secondary' }}-lt">{{ $notice->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.notices.destroy', $notice) }}" method="POST" onsubmit="return confirm('Delete this notice?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-secondary py-4">No notices yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $notices->links() }}</div>
</div>
@endsection
