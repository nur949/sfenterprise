@extends('admin.layout')

@section('title', 'Categories')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col"><h2 class="page-title">Categories</h2></div>
    <div class="col-auto"><a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Add Category</a></div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Category</th><th>Slug</th><th>Products</th><th>Sort</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($categories as $category)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                @if($category->image)<img src="{{ asset($category->image) }}" class="table-img" alt="">@endif
                @if($category->parent)<span class="text-secondary ms-3">&#8627;</span>@endif
                <strong>{{ $category->name }}</strong>
                @if($category->parent)<span class="text-secondary small">in {{ $category->parent->name }}</span>@endif
                @if($category->is_featured)<span class="badge bg-yellow-lt">Homepage</span>@endif
              </div>
            </td>
            <td class="text-secondary">{{ $category->slug }}</td>
            <td>{{ $category->products_count }}</td>
            <td>{{ $category->sort_order }}</td>
            <td><span class="badge bg-{{ $category->is_active ? 'green' : 'secondary' }}-lt">{{ $category->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete category AND all its products?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">No categories</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $categories->links() }}</div>
</div>
@endsection
