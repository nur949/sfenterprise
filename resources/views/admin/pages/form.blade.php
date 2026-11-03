@extends('admin.layout')

@section('title', $page->exists ? 'Edit Page' : 'Create Page')

@section('content')
<div class="page-header mb-3">
  <h2 class="page-title">{{ $page->exists ? 'Edit Page' : 'Create Page' }}</h2>
</div>

<div class="card" style="max-width:860px">
  <div class="card-body">
    <form action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" method="POST">
      @csrf
      @if($page->exists) @method('PUT') @endif
      <div class="mb-3">
        <label class="form-label required">Title</label>
        <input type="text" name="title" value="{{ old('title', $page->title) }}" class="form-control" placeholder="e.g. Return Policy, Terms & Conditions" required>
        @if($page->exists)<div class="text-secondary small mt-1">URL: /page/{{ $page->slug }}</div>@endif
      </div>
      <div class="mb-3">
        <label class="form-label">Content</label>
        <textarea name="content" class="form-control rich-editor">{{ old('content', $page->content) }}</textarea>
      </div>
      <label class="form-check form-switch mb-2">
        <input class="form-check-input" type="checkbox" name="show_in_footer" value="1" {{ old('show_in_footer', $page->show_in_footer ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Show link in site footer</span>
      </label>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $page->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Active</span>
      </label>
      <button class="btn btn-primary">{{ $page->exists ? 'Update Page' : 'Create Page' }}</button>
      <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>

@include('admin.partials.editor')
@endsection
