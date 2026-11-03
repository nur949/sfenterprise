@extends('admin.layout')

@section('title', 'Pixels Setting')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Pixels Setting</h3></div>
  <div class="card-body">
    <p class="text-secondary">IDs are injected on every frontend page automatically. Leave blank to disable.</p>
    <form action="{{ route('admin.settings.update', 'pixels') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Facebook Pixel ID</label>
        <input type="text" name="fb_pixel_id" value="{{ setting('fb_pixel_id') }}" class="form-control" placeholder="e.g. 123456789012345">
      </div>

      <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <label class="form-label mb-0">Additional Facebook Pixels</label>
          <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPixelRow()">+ Add Pixel</button>
        </div>
        <p class="text-secondary small mb-2">Run more than one Facebook Pixel on the site (e.g. an agency pixel alongside your own). Each fires <code>PageView</code> and every tracked event automatically. The access token is optional per pixel and only needed if you also want server-side (CAPI) Purchase events for that pixel.</p>
        <div id="extraPixelRows">
          @php $extraPixels = json_decode(setting('fb_extra_pixels', '[]'), true) ?: []; @endphp
          @foreach($extraPixels as $ep)
            <div class="row g-2 mb-2 extra-pixel-row">
              <div class="col-5">
                <input type="text" name="extra_pixel_id[]" value="{{ $ep['id'] ?? '' }}" class="form-control" placeholder="Pixel ID">
              </div>
              <div class="col-6">
                <input type="text" name="extra_pixel_token[]" value="{{ $ep['token'] ?? '' }}" class="form-control" placeholder="CAPI access token (optional)" autocomplete="off">
              </div>
              <div class="col-1">
                <button type="button" class="btn btn-outline-danger w-100" onclick="this.closest('.extra-pixel-row').remove()">&times;</button>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Google Tag Manager ID</label>
        <input type="text" name="gtm_id" value="{{ setting('gtm_id') }}" class="form-control" placeholder="e.g. GTM-XXXXXXX">
      </div>
      <div class="mb-3">
        <label class="form-label">Google Analytics ID</label>
        <input type="text" name="ga_id" value="{{ setting('ga_id') }}" class="form-control" placeholder="e.g. G-XXXXXXXXXX">
      </div>

      <h4 class="mt-4 mb-2">Server-Side Tracking (Facebook Conversions API)</h4>
      <p class="text-secondary small">Sends a server-side Purchase event to Facebook on every completed order — works even when browser pixels are blocked by ad blockers or iOS. Requires the Pixel ID above plus a CAPI access token (Events Manager > Settings > Conversions API > Generate access token).</p>
      <label class="form-check form-switch mb-3">
        <input type="hidden" name="fb_capi_enabled" value="0">
        <input class="form-check-input" type="checkbox" name="fb_capi_enabled" value="1" {{ setting('fb_capi_enabled') === '1' ? 'checked' : '' }}>
        <span class="form-check-label">Enable server-side Purchase events</span>
      </label>
      <div class="mb-3">
        <label class="form-label">Conversions API Access Token</label>
        <textarea name="fb_capi_token" rows="2" class="form-control" autocomplete="off">{{ setting('fb_capi_token') }}</textarea>
      </div>
      <div class="mb-3" style="max-width:320px">
        <label class="form-label">Test Event Code (optional, for testing in Events Manager)</label>
        <input type="text" name="fb_capi_test_code" value="{{ setting('fb_capi_test_code') }}" class="form-control" placeholder="TEST12345">
      </div>

      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>

<script>
function addPixelRow(){
  const wrap = document.getElementById('extraPixelRows');
  const row = document.createElement('div');
  row.className = 'row g-2 mb-2 extra-pixel-row';
  row.innerHTML =
    '<div class="col-5"><input type="text" name="extra_pixel_id[]" class="form-control" placeholder="Pixel ID"></div>' +
    '<div class="col-6"><input type="text" name="extra_pixel_token[]" class="form-control" placeholder="CAPI access token (optional)" autocomplete="off"></div>' +
    '<div class="col-1"><button type="button" class="btn btn-outline-danger w-100" onclick="this.closest(\'.extra-pixel-row\').remove()">&times;</button></div>';
  wrap.appendChild(row);
}
</script>
@endsection
