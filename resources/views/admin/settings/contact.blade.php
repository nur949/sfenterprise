@extends('admin.layout')

@section('title', 'Contact')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Contact</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.settings.update', 'contact') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Hotline</label>
        <input type="text" name="hotline" value="{{ setting('hotline') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Hotline hours</label>
        <input type="text" name="support_hours" value="{{ setting('support_hours') }}" class="form-control" placeholder="10 AM - 7 PM" maxlength="40">
        <div class="text-secondary small mt-1">Shown above the hotline number in the header.</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ setting('email') }}" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" name="address" value="{{ setting('address') }}" class="form-control">
      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>
</div>
@endsection
