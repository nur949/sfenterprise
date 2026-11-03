@extends('admin.layout')

@section('title', 'General Setting')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">General Setting</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.settings.update', 'general') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label class="form-label">Site Name</label>
        <input type="text" name="site_name" value="{{ setting('site_name') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Tagline</label>
        <input type="text" name="site_tagline" value="{{ setting('site_tagline') }}" class="form-control">
      </div>
      @foreach([
        ['logo', 'Logo for light backgrounds', 'Invoice, login form, landing pages and social sharing.', brand_logo(), '#f3f4f6'],
        ['logo_light', 'Logo for dark backgrounds', 'Header, footer, admin sidebar and login panel. Use a version with white text.', brand_logo(true), '#0a1b33'],
        ['favicon', 'Favicon (square)', 'Browser tab icon on the website and admin panel.', brand_favicon(), '#f3f4f6'],
      ] as [$key, $label, $hint, $url, $bg])
        <div class="mb-4">
          <label class="form-label">{{ $label }} <span class="text-secondary fw-normal">(PNG, max 2MB)</span></label>
          <div class="mb-2 d-flex align-items-center gap-3 flex-wrap">
            <img src="{{ $url }}" style="height:64px;width:auto;background:{{ $bg }};padding:6px;border-radius:8px" alt="Current {{ $label }}">
            @if(setting($key))
              <label class="form-check mb-0">
                <input type="checkbox" name="remove_{{ $key }}" value="1" class="form-check-input">
                <span class="form-check-label">Reset to the default Secure Mart file</span>
              </label>
            @endif
          </div>
          <input type="file" name="{{ $key }}" class="form-control" accept="image/png,image/jpeg,image/webp,image/svg+xml">
          <div class="text-secondary small mt-1">{{ $hint }}</div>
        </div>
      @endforeach
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>
@endsection
