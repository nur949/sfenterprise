@extends('admin.layout')

@section('title', 'Banner & Sliders')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col"><h2 class="page-title">Banner &amp; Sliders</h2></div>
    <div class="col-auto"><a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">Add Slider</a></div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Image</th><th>Title</th><th>Link</th><th>Sort</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($sliders as $slider)
          <tr>
            <td><img src="{{ asset($slider->image) }}" style="width:120px;border-radius:8px" alt=""></td>
            <td>
              <strong>{{ $slider->title }}</strong>
              <div class="text-secondary small">{{ $slider->subtitle }}</div>
            </td>
            <td class="text-secondary">{{ $slider->link ?: '—' }}</td>
            <td>{{ $slider->sort_order }}</td>
            <td><span class="badge bg-{{ $slider->is_active ? 'green' : 'secondary' }}-lt">{{ $slider->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.sliders.edit', $slider) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" onsubmit="return confirm('Delete slider?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">No sliders</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $sliders->links() }}</div>
</div>
@endsection
