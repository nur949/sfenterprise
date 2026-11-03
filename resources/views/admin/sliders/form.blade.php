@extends('admin.layout')

@section('title', $slider->exists ? 'Edit Slider' : 'Add Slider')

@section('content')
<div class="page-header mb-3">
  <h2 class="page-title">{{ $slider->exists ? 'Edit Slider' : 'Add Slider' }}</h2>
</div>

<div class="card" style="max-width:640px">
  <div class="card-body">
    <form action="{{ $slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @if($slider->exists) @method('PUT') @endif
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="{{ old('title', $slider->title) }}" class="form-control" placeholder="Upgrade Your|Digital Life">
        <div class="text-secondary small mt-1">Use | to split the title: text after | shows on a second line in yellow.</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Subtitle</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $slider->subtitle) }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Link (optional)</label>
        <input type="text" name="link" value="{{ old('link', $slider->link) }}" class="form-control" placeholder="/category/mens-fashion">
      </div>
      <div class="mb-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order ?? 0) }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label {{ $slider->exists ? '' : 'required' }}">Image (recommended 1400×450)</label>
        @if($slider->image)
          <div class="mb-2"><img src="{{ asset($slider->image) }}" style="max-width:220px;border-radius:8px"></div>
        @endif
        <input type="file" name="image" class="form-control" accept="image/*" {{ $slider->exists ? '' : 'required' }}>
      </div>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Active</span>
      </label>
      <button class="btn btn-primary">{{ $slider->exists ? 'Update' : 'Create' }}</button>
      <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection
