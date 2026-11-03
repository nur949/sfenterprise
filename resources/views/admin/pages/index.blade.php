@extends('admin.layout')

@section('title', 'Pages')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col"><h2 class="page-title">Pages</h2></div>
    <div class="col-auto"><a href="{{ route('admin.pages.create') }}" class="btn btn-primary">Create Page</a></div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table table-striped">
      <thead><tr><th class="w-1">SL</th><th>Title</th><th>URL</th><th>Footer</th><th>Status</th><th class="w-1">Action</th></tr></thead>
      <tbody>
        @forelse($pages as $page)
          <tr>
            <td>{{ ($pages->firstItem() ?? 1) + $loop->index }}</td>
            <td><strong>{{ $page->title }}</strong></td>
            <td><a href="{{ route('page', $page->slug) }}" target="_blank">/page/{{ $page->slug }}</a></td>
            <td>@if($page->show_in_footer)<span class="badge bg-blue-lt">Footer</span>@endif</td>
            <td><span class="badge bg-{{ $page->is_active ? 'green' : 'secondary' }}-lt">{{ $page->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-purple">Edit</a>
                <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" onsubmit="return confirm('Delete page?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">No pages yet</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $pages->links() }}</div>
</div>
@endsection
