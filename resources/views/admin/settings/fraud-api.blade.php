@extends('admin.layout')

@section('title', 'Fraud Check API')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Fraud Check API — BD Courier</h3></div>
  <div class="card-body">
    <p class="text-secondary">Powers the Fraud Check button on the order list: courier-wise delivery history (total, success, cancelled, ratio) for any customer phone number. Get an API key from bdcourier.com.</p>
    <form action="{{ route('admin.settings.update', 'fraud-api') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">BD Courier API Key</label>
        <input type="text" name="bdcourier_api_key" value="{{ setting('bdcourier_api_key') }}" class="form-control" autocomplete="off">
      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>
@endsection
