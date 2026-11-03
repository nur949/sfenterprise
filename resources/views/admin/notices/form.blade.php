@extends('admin.layout')

@section('title', $notice->exists ? 'Edit Notice' : 'Add Notice')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">{{ $notice->exists ? 'Edit Notice' : 'Add Notice' }}</h2></div>

<div class="card" style="max-width:820px">
  <div class="card-body">
    <form action="{{ $notice->exists ? route('admin.notices.update', $notice) : route('admin.notices.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @if($notice->exists) @method('PUT') @endif
      <div class="mb-3">
        <label class="form-label required">Title</label>
        <input type="text" name="title" value="{{ old('title', $notice->title) }}" class="form-control @error('title') is-invalid @enderror" maxlength="200" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Details</label>
        <textarea name="body" rows="8" class="form-control @error('body') is-invalid @enderror" maxlength="10000" placeholder="Write the notice. Line breaks are kept.">{{ old('body', $notice->body) }}</textarea>
        @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Attachment (PDF or image)</label>
          <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror" accept="application/pdf,image/jpeg,image/png,image/webp">
          <div class="form-hint">Max 5 MB.</div>
          @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
          @if($notice->attachment)
            <div class="mt-2 small">
              Current: <a href="{{ asset($notice->attachment) }}" target="_blank" rel="noopener">{{ $notice->attachment_name ?: 'file' }}</a>
              <label class="form-check d-inline-flex ms-2"><input type="checkbox" name="remove_attachment" value="1" class="form-check-input me-1"> Remove</label>
            </div>
          @endif
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Publish date</label>
          <input type="datetime-local" name="published_at" value="{{ old('published_at', $notice->published_at?->timezone('Asia/Dhaka')->format('Y-m-d\TH:i')) }}" class="form-control">
          <div class="form-hint">A future date publishes it then.</div>
        </div>
      </div>
      <label class="form-check form-switch mb-2">
        <input class="form-check-input" type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $notice->is_pinned) ? 'checked' : '' }}>
        <span class="form-check-label">Pin to the top</span>
      </label>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $notice->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Show on website</span>
      </label>
      <button class="btn btn-primary">{{ $notice->exists ? 'Update' : 'Publish' }}</button>
      <a href="{{ route('admin.notices.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection
