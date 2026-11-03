@extends('admin.layout')

@section('title', $coupon->exists ? 'Edit Coupon' : 'Add Coupon')

@section('content')
<div class="page-header mb-3">
  <h2 class="page-title">{{ $coupon->exists ? 'Edit Coupon' : 'Add Coupon' }}</h2>
</div>

<div class="card" style="max-width:560px">
  <div class="card-body">
    <form action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" method="POST">
      @csrf
      @if($coupon->exists) @method('PUT') @endif
      <div class="mb-3">
        <label class="form-label required">Code</label>
        <input type="text" name="code" value="{{ old('code', $coupon->code) }}" class="form-control text-uppercase" required>
      </div>
      <div class="row">
        <div class="col-6 mb-3">
          <label class="form-label required">Type</label>
          <select name="type" class="form-select">
            <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed amount</option>
            <option value="percent" {{ old('type', $coupon->type) === 'percent' ? 'selected' : '' }}>Percent</option>
          </select>
        </div>
        <div class="col-6 mb-3">
          <label class="form-label required">Value</label>
          <input type="number" step="0.01" name="value" value="{{ old('value', $coupon->value) }}" class="form-control" required>
        </div>
      </div>
      <div class="row">
        <div class="col-6 mb-3">
          <label class="form-label">Minimum Order</label>
          <input type="number" step="0.01" name="min_order" value="{{ old('min_order', $coupon->min_order ?? 0) }}" class="form-control">
        </div>
        <div class="col-6 mb-3">
          <label class="form-label">Expires At</label>
          <input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}" class="form-control">
        </div>
      </div>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Active</span>
      </label>
      <button class="btn btn-primary">{{ $coupon->exists ? 'Update' : 'Create' }}</button>
      <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection
