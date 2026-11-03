@extends('admin.layout')

@section('title', 'Courier API')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<form action="{{ route('admin.settings.update', 'courier-api') }}" method="POST">
  @csrf

  <div class="card mb-3" style="max-width:820px">
    <div class="card-header">
      <h3 class="card-title">Steadfast</h3>
      <div class="card-actions">
        <span class="badge bg-{{ \App\Services\Steadfast::configured() ? 'green' : 'secondary' }}-lt">
          {{ \App\Services\Steadfast::configured() ? 'Configured' : 'Not configured' }}
        </span>
      </div>
    </div>
    <div class="card-body">
      <p class="text-secondary small">Keys from the Steadfast merchant portal (steadfast.com.bd) — API section.</p>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">API Key</label>
          <input type="text" name="steadfast_api_key" value="{{ setting('steadfast_api_key') }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Secret Key</label>
          <input type="text" name="steadfast_secret_key" value="{{ setting('steadfast_secret_key') }}" class="form-control" autocomplete="off">
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3" style="max-width:820px">
    <div class="card-header">
      <h3 class="card-title">Pathao</h3>
      <div class="card-actions">
        <span class="badge bg-{{ \App\Services\Pathao::configured() ? 'green' : 'secondary' }}-lt">
          {{ \App\Services\Pathao::configured() ? 'Configured' : 'Not configured' }}
        </span>
      </div>
    </div>
    <div class="card-body">
      <p class="text-secondary small">Merchant credentials from Pathao Courier (Merchant Panel > Developer API). Store ID is required; city/zone IDs are the default pickup area used when creating consignments.</p>
      <div class="mb-3">
        <label class="form-label">Base URL</label>
        <input type="text" name="pathao_base_url" value="{{ setting('pathao_base_url', 'https://api-hermes.pathao.com') }}" class="form-control">
        <div class="text-secondary small">Sandbox: https://courier-api-sandbox.pathao.com</div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Client ID</label>
          <input type="text" name="pathao_client_id" value="{{ setting('pathao_client_id') }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Client Secret</label>
          <input type="text" name="pathao_client_secret" value="{{ setting('pathao_client_secret') }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Username (merchant email)</label>
          <input type="text" name="pathao_username" value="{{ setting('pathao_username') }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Password</label>
          <input type="text" name="pathao_password" value="{{ setting('pathao_password') }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Store ID</label>
          <input type="text" name="pathao_store_id" value="{{ setting('pathao_store_id') }}" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">City ID</label>
          <input type="number" name="pathao_city_id" value="{{ setting('pathao_city_id', 1) }}" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Zone ID</label>
          <input type="number" name="pathao_zone_id" value="{{ setting('pathao_zone_id', 1) }}" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Delivery Type</label>
          <select name="pathao_delivery_type" class="form-select">
            <option value="48" {{ (string) setting('pathao_delivery_type', 48) === '48' ? 'selected' : '' }}>48 — Normal</option>
            <option value="12" {{ (string) setting('pathao_delivery_type') === '12' ? 'selected' : '' }}>12 — On Demand</option>
          </select>
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Item Weight (kg)</label>
          <input type="number" step="0.1" name="pathao_item_weight" value="{{ setting('pathao_item_weight', 0.5) }}" class="form-control">
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3" style="max-width:820px">
    <div class="card-header">
      <h3 class="card-title">Carrybee</h3>
      <div class="card-actions">
        <span class="badge bg-{{ \App\Services\Carrybee::configured() ? 'green' : 'secondary' }}-lt">
          {{ \App\Services\Carrybee::configured() ? 'Configured' : 'Not configured' }}
        </span>
      </div>
    </div>
    <div class="card-body">
      <p class="text-secondary small">API token from the Carrybee merchant panel. Confirm the base URL with their support if consignment creation returns a 404.</p>
      <div class="mb-3">
        <label class="form-label">Base URL</label>
        <input type="text" name="carrybee_base_url" value="{{ setting('carrybee_base_url', 'https://api.carrybee.co') }}" class="form-control">
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">API Key / Token</label>
          <input type="text" name="carrybee_api_key" value="{{ setting('carrybee_api_key') }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Secret Key <span class="text-secondary">(if provided)</span></label>
          <input type="text" name="carrybee_secret_key" value="{{ setting('carrybee_secret_key') }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Default City</label>
          <input type="text" name="carrybee_city" value="{{ setting('carrybee_city', 'Dhaka') }}" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Item Weight (kg)</label>
          <input type="number" step="0.1" name="carrybee_item_weight" value="{{ setting('carrybee_item_weight', 0.5) }}" class="form-control">
        </div>
      </div>
    </div>
  </div>

  <button class="btn btn-primary">Save Settings</button>
</form>
@endsection
