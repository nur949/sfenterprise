@extends('admin.layout')

@section('title', 'Shipping & Payment')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Shipping &amp; Payment</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.settings.update', 'shipping') }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Inside Dhaka (Taka)</label>
          <input type="number" name="delivery_inside" value="{{ setting('delivery_inside') }}" class="form-control" min="0">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Outside Dhaka (Taka)</label>
          <input type="number" name="delivery_outside" value="{{ setting('delivery_outside') }}" class="form-control" min="0">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Free Delivery Minimum Order (Taka)</label>
        <input type="number" name="free_shipping_min" value="{{ setting('free_shipping_min', 0) }}" class="form-control" min="0">
        <div class="text-secondary small mt-1">Orders with a subtotal at or above this amount get free delivery. Set 0 to turn free delivery off.</div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Top Bar Shipping Text</label>
          <input type="text" name="topbar_shipping" value="{{ setting('topbar_shipping') }}" class="form-control" placeholder="Free Shipping on Orders Over ৳5,000">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Homepage Shipping Note</label>
          <input type="text" name="free_shipping_note" value="{{ setting('free_shipping_note') }}" class="form-control" placeholder="On Orders Over ৳5,000">
        </div>
      </div>
      <hr>
      <h3 class="card-title mb-3">Online bank payment</h3>
      <input type="hidden" name="bank_payment_enabled" value="0">
      <label class="form-check form-switch mb-3">
        <input type="checkbox" name="bank_payment_enabled" value="1" class="form-check-input" @checked(setting('bank_payment_enabled') === '1')>
        <span class="form-check-label">Offer online bank transfer at checkout</span>
      </label>
      <div class="mb-3">
        <label class="form-label">Bank account details shown to the customer</label>
        <textarea name="bank_payment_details" rows="5" class="form-control" placeholder="Bank: ...&#10;Branch: ...&#10;Account name: SF Enterprise&#10;Account number: ...&#10;Routing number: ...">{{ setting('bank_payment_details') }}</textarea>
        <div class="text-secondary small mt-1">The option appears only when it is turned on and these details are filled. The customer enters the transaction or reference number, shown on the order.</div>
      </div>
      <div class="mb-3">
        <label class="form-label">bKash / Nagad number</label>
        <input type="text" name="mobile_pay_number" value="{{ setting('mobile_pay_number') }}" class="form-control" maxlength="20" placeholder="01865-016801">
        <div class="text-secondary small mt-1">Shown with the bank details at checkout and next to the bKash and Nagad logos in the footer.</div>
      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>
@endsection
