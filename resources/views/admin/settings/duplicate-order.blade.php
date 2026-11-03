@extends('admin.layout')

@section('title', 'Duplicate Order Setting')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Duplicate Order Setting</h3></div>
  <div class="card-body">
    <p class="text-secondary">When enabled, the same phone number cannot place a second order within the time window below. Protects against accidental double submits and fake repeat orders.</p>
    <form action="{{ route('admin.settings.update', 'duplicate-order') }}" method="POST">
      @csrf
      <label class="form-check form-switch mb-3">
        <input type="hidden" name="duplicate_block_enabled" value="0">
        <input class="form-check-input" type="checkbox" name="duplicate_block_enabled" value="1" {{ setting('duplicate_block_enabled') === '1' ? 'checked' : '' }}>
        <span class="form-check-label">Block duplicate orders</span>
      </label>
      <div class="mb-3" style="max-width:280px">
        <label class="form-label">Block window (minutes)</label>
        <input type="number" name="duplicate_window_minutes" value="{{ setting('duplicate_window_minutes', 60) }}" min="1" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Message shown to customer when blocked</label>
        <textarea name="duplicate_block_message" rows="3" class="form-control">{{ setting('duplicate_block_message') }}</textarea>
        <div class="text-secondary small mt-1">Use <code>{hotline}</code> to insert the hotline number automatically. Tip: keep it generic — do not reveal that the same phone number was detected.</div>
      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>
@endsection
