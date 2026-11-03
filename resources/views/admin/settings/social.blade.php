@extends('admin.layout')

@section('title', 'Social Media')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Social Media</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.settings.update', 'social') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Facebook Page URL</label>
        <input type="text" name="facebook" value="{{ setting('facebook') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">YouTube Channel URL</label>
        <input type="text" name="youtube" value="{{ setting('youtube') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Instagram URL</label>
        <input type="text" name="instagram" value="{{ setting('instagram') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">TikTok URL</label>
        <input type="text" name="tiktok" value="{{ setting('tiktok') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">WhatsApp Number (8801XXXXXXXXX)</label>
        <input type="text" name="whatsapp" value="{{ setting('whatsapp') }}" class="form-control">
      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>
@endsection
