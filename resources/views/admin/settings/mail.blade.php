@extends('admin.layout')

@section('title', 'Mail (SMTP)')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:760px">
  <div class="card-header">
    <h3 class="card-title">Mail (SMTP)</h3>
    <div class="card-actions">
      <span class="badge bg-{{ \App\Support\MailSettings::configured() ? 'green' : 'secondary' }}-lt">{{ \App\Support\MailSettings::configured() ? 'Configured' : 'Not set up' }}</span>
    </div>
  </div>
  <div class="card-body">
    <p class="text-secondary">Job applications are always saved in Admin &gt; Applications. With these settings each one is also mailed to the careers address with the CV attached. For a cPanel email account use the mail server shown in cPanel &gt; Email Accounts &gt; Connect Devices (usually port 465, SSL).</p>
    <form action="{{ route('admin.settings.update', 'mail') }}" method="POST" autocomplete="off">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">SMTP host</label>
          <input type="text" name="mail_host" value="{{ old('mail_host', setting('mail_host')) }}" class="form-control" placeholder="mail.yourdomain.com">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Port</label>
          <input type="number" name="mail_port" value="{{ old('mail_port', setting('mail_port', 465)) }}" class="form-control">
        </div>
        <div class="col-md-3 mb-3">
          <label class="form-label">Encryption</label>
          <select name="mail_encryption" class="form-select">
            @foreach(['ssl' => 'SSL (465)', 'tls' => 'TLS (587)'] as $v => $l)
              <option value="{{ $v }}" @selected(old('mail_encryption', setting('mail_encryption', 'ssl')) === $v)>{{ $l }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Username (email account)</label>
          <input type="text" name="mail_username" value="{{ old('mail_username', setting('mail_username')) }}" class="form-control" autocomplete="off">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="mail_password" value="" class="form-control" autocomplete="new-password" placeholder="{{ setting('mail_password') ? 'Saved. Leave empty to keep it' : '' }}">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">From address</label>
          <input type="email" name="mail_from_address" value="{{ old('mail_from_address', setting('mail_from_address')) }}" class="form-control" placeholder="Same as username if empty">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">From name</label>
          <input type="text" name="mail_from_name" value="{{ old('mail_from_name', setting('mail_from_name', setting('site_name', 'SF Enterprise'))) }}" class="form-control">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Send job applications to</label>
        <input type="email" name="careers_email" value="{{ old('careers_email', setting('careers_email')) }}" class="form-control" placeholder="{{ setting('email') ?: 'careers@yourdomain.com' }}">
        <div class="form-hint">Empty uses the contact email ({{ setting('email') ?: 'not set' }}).</div>
      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
    <form action="{{ route('admin.settings.mail-test') }}" method="POST" class="mt-3">
      @csrf
      <button class="btn btn-outline-primary" @disabled(! \App\Support\MailSettings::configured())>Send test mail</button>
    </form>
  </div>
</div>
@endsection
