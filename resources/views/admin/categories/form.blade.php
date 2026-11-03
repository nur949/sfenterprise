@extends('admin.layout')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
<div class="page-header mb-3">
  <h2 class="page-title">{{ $category->exists ? 'Edit Category' : 'Add Category' }}</h2>
</div>

<div class="card" style="max-width:640px">
  <div class="card-body">
    <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @if($category->exists) @method('PUT') @endif
      <div class="mb-3">
        <label class="form-label required">Name</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Parent Category</label>
        <select name="parent_id" class="form-select">
          <option value="">None (top-level category)</option>
          @foreach($parents as $p)
            <option value="{{ $p->id }}" {{ (string) old('parent_id', $category->parent_id) === (string) $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Storefront Icon</label>
        <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="form-control" placeholder="phone, laptop, sofa, shirt, beauty, baby, basket, car, book, dumbbell ...">
        <div class="text-secondary small mt-1">Icon key shown in menus and the homepage icon row. Leave empty to use the parent's icon.</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Image</label>
        @if($category->image)
          <div class="mb-2"><img src="{{ asset($category->image) }}" style="max-width:90px;border-radius:8px"></div>
        @endif
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
        <div class="text-secondary small mt-1">JPG, PNG or WebP, up to 5 MB. Saved as WebP automatically. Portrait 700 x 1000 fits the homepage tiles best.</div>
        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Active</span>
      </label>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }}>
        <span class="form-check-label">Show in homepage icon row</span>
      </label>
      <button class="btn btn-primary">{{ $category->exists ? 'Update' : 'Create' }}</button>
      <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection
