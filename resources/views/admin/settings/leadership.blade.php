@extends('admin.layout')

@section('title', 'Leadership Messages')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

@php $leaders = \App\Support\Leadership::all(); @endphp

<form action="{{ route('admin.settings.update', 'leadership') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="card mb-3" style="max-width:960px">
    <div class="card-header"><h3 class="card-title">Leadership Messages</h3></div>
    <div class="card-body">
      <div class="text-secondary small mb-3">Shown on the home page and on the <a href="{{ route('leadership') }}" target="_blank" rel="noopener">Leadership page</a>. Empty fields fall back to the demo text and photo, so replace all of them before launch.</div>
      <div class="row">
        <div class="col-md-8 mb-3">
          <label class="form-label">Section heading</label>
          <input type="text" name="leaders_heading" value="{{ old('leaders_heading', setting('leaders_heading')) }}" class="form-control" placeholder="From our leadership" maxlength="120">
        </div>
        <div class="col-md-4 mb-3 d-flex align-items-end">
          <label class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="leaders_enabled" value="1" {{ setting('leaders_enabled', '1') === '1' ? 'checked' : '' }}>
            <span class="form-check-label">Show on home page</span>
          </label>
        </div>
      </div>
    </div>
  </div>

  @foreach($leaders as $role => $l)
    <div class="card mb-3" style="max-width:960px">
      <div class="card-header"><h3 class="card-title">{{ $l['label'] }}</h3></div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3 mb-3">
            <img src="{{ $l['photo'] }}" alt="" class="rounded border" style="width:100%;aspect-ratio:4/5;object-fit:cover">
            <input type="file" name="leader_{{ $role }}_photo" class="form-control mt-2 @error('leader_'.$role.'_photo') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
            @error('leader_'.$role.'_photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="text-secondary small mt-1">Portrait, at least 600 x 750 px, JPG/PNG/WebP up to 2 MB.</div>
            @if(setting('leader_'.$role.'_photo'))
              <label class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_leader_{{ $role }}_photo" value="1"><span class="form-check-label">Remove uploaded photo</span></label>
            @endif
          </div>
          <div class="col-md-9">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="leader_{{ $role }}_name" value="{{ old('leader_'.$role.'_name', setting('leader_'.$role.'_name')) }}" class="form-control" placeholder="{{ $l['name'] }}" maxlength="100">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Designation</label>
                <input type="text" name="leader_{{ $role }}_title" value="{{ old('leader_'.$role.'_title', setting('leader_'.$role.'_title')) }}" class="form-control" placeholder="{{ $l['title'] }}" maxlength="120">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Highlight quote</label>
              <textarea name="leader_{{ $role }}_quote" rows="2" class="form-control" maxlength="300" placeholder="{{ $l['quote'] }}">{{ old('leader_'.$role.'_quote', setting('leader_'.$role.'_quote')) }}</textarea>
            </div>
            <div>
              <label class="form-label">Full message</label>
              <textarea name="leader_{{ $role }}_message" rows="8" class="form-control" maxlength="5000" placeholder="{{ $l['message'] }}">{{ old('leader_'.$role.'_message', setting('leader_'.$role.'_message')) }}</textarea>
              <div class="text-secondary small mt-1">Leave a blank line between paragraphs.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endforeach

  <button class="btn btn-primary">Save Leadership Messages</button>
</form>
@endsection
