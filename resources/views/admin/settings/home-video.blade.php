@extends('admin.layout')

@section('title', 'Home Video')

@php
  $current = youtube_video(old('promo_youtube', setting('promo_youtube')));
@endphp

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Home page video</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.settings.update', 'home-video') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label" for="promo_youtube">YouTube video link</label>
        <input type="url" name="promo_youtube" id="promo_youtube" value="{{ old('promo_youtube', setting('promo_youtube')) }}" class="form-control @error('promo_youtube') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=..." maxlength="300">
        @error('promo_youtube')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="text-secondary small mt-1">A normal video, youtu.be or Shorts link. Leave empty to hide the section.</div>
      </div>
      @if($current)
        <div class="mb-3">
          <div class="form-label">Current video</div>
          <a href="{{ $current['watch'] }}" target="_blank" rel="noopener" class="d-inline-block border rounded overflow-hidden">
            <img src="{{ $current['thumb'] }}" alt="Current home page video" width="240" height="180" style="display:block;object-fit:cover">
          </a>
        </div>
      @endif
      <div class="mb-3">
        <label class="form-label" for="promo_video_title">Heading</label>
        <input type="text" name="promo_video_title" id="promo_video_title" value="{{ old('promo_video_title', setting('promo_video_title')) }}" class="form-control" maxlength="120" placeholder="See SF Enterprise in action">
      </div>
      <div class="mb-3">
        <label class="form-label" for="promo_video_text">Text</label>
        <textarea name="promo_video_text" id="promo_video_text" rows="3" class="form-control" maxlength="400" placeholder="Our batteries, our people and the work behind every delivery.">{{ old('promo_video_text', setting('promo_video_text')) }}</textarea>
      </div>
      <div class="mb-3">
        <label class="form-label" for="promo_video_points">Key points</label>
        <textarea name="promo_video_points" id="promo_video_points" rows="3" class="form-control" maxlength="400" placeholder="One point per line, up to three">{{ old('promo_video_points', setting('promo_video_points')) }}</textarea>
        <div class="text-secondary small mt-1">One per line, up to three. Shown with a tick next to the video.</div>
      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>
@endsection
