@extends('admin.layout')

@section('title', $dealer->exists ? 'Edit Dealer' : 'Add Dealer')

@section('content')
<div class="page-header mb-3">
  <h2 class="page-title">{{ $dealer->exists ? 'Edit Dealer' : 'Add Dealer' }}</h2>
</div>

<div class="card" style="max-width:760px">
  <div class="card-body">
    <form action="{{ $dealer->exists ? route('admin.dealers.update', $dealer) : route('admin.dealers.store') }}" method="POST">
      @csrf
      @if($dealer->exists) @method('PUT') @endif
      <div class="row">
        <div class="col-md-7 mb-3">
          <label class="form-label required">Shop name</label>
          <input type="text" name="shop_name" value="{{ old('shop_name', $dealer->shop_name) }}" class="form-control @error('shop_name') is-invalid @enderror" maxlength="120" required>
          @error('shop_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-5 mb-3">
          <label class="form-label">Owner / contact person</label>
          <input type="text" name="contact_name" value="{{ old('contact_name', $dealer->contact_name) }}" class="form-control" maxlength="100">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Mobile number</label>
          <input type="tel" name="phone" value="{{ old('phone', $dealer->phone) }}" class="form-control @error('phone') is-invalid @enderror" placeholder="01XXXXXXXXX" maxlength="20">
          @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Second number</label>
          <input type="tel" name="phone_alt" value="{{ old('phone_alt', $dealer->phone_alt) }}" class="form-control @error('phone_alt') is-invalid @enderror" maxlength="20">
          @error('phone_alt')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label required">District</label>
          <input type="text" name="district" value="{{ old('district', $dealer->district) }}" class="form-control @error('district') is-invalid @enderror" list="districtList" maxlength="60" required>
          <datalist id="districtList">@foreach(\App\Models\Dealer::DISTRICTS as $d)<option value="{{ $d }}">@endforeach</datalist>
          @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Thana / Upazila</label>
          <input type="text" name="thana" value="{{ old('thana', $dealer->thana) }}" class="form-control @error('thana') is-invalid @enderror" list="thanaList" placeholder="e.g. Bhaluka, Savar, Gazipur Sadar" maxlength="60">
          <datalist id="thanaList">@foreach(\App\Support\BdLocations::thanaNames() as $t)<option value="{{ $t }}">@endforeach</datalist>
          <div class="text-secondary small mt-1">Pick a thana of the chosen district from the list, so the shop shows under the thana filter and its Bangla name is found in search.</div>
          @error('thana')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Area / Bazar</label>
          <input type="text" name="area" value="{{ old('area', $dealer->area) }}" class="form-control" placeholder="e.g. Mirpur 10, Chandana Chowrasta" maxlength="100">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label required">Full address</label>
        <input type="text" name="address" value="{{ old('address', $dealer->address) }}" class="form-control @error('address') is-invalid @enderror" placeholder="Shop number, market, road" maxlength="255" required>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Google Maps link</label>
        <input type="url" name="map_url" value="{{ old('map_url', $dealer->map_url) }}" class="form-control @error('map_url') is-invalid @enderror" placeholder="https://maps.app.goo.gl/..." maxlength="500">
        <div class="form-hint">Optional. Without it, the Directions button searches the address on Google Maps.</div>
        @error('map_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="row">
        <div class="col-md-8 mb-3">
          <label class="form-label">Brands in stock</label>
          <input type="text" name="brands" value="{{ old('brands', $dealer->brands) }}" class="form-control" placeholder="Pollo Supreme, Nexcell" maxlength="150">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Sort order</label>
          <input type="number" name="sort_order" value="{{ old('sort_order', $dealer->sort_order ?? 0) }}" class="form-control" min="0">
        </div>
      </div>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $dealer->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Show on website</span>
      </label>
      <button class="btn btn-primary">{{ $dealer->exists ? 'Update' : 'Add Dealer' }}</button>
      <a href="{{ route('admin.dealers.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection
