@extends('front.layout')

@section('title', 'Dealership Application')
@section('meta_description', 'Apply online to become an SF Enterprise battery dealer. Fill in your shop, bank and nominee details and upload your photo, trade licence and NID.')

@php
  $hotline = trim(explode(',', (string) setting('hotline'))[0] ?? '');
  // name => [label, required, maxlength, type, placeholder, column class]
  $business = [
      'business_name' => ['প্রতিষ্ঠানের নাম', true, 150, 'text', '', 'col-md-6'],
      'owner_name' => ['মালিকের নাম', true, 120, 'text', '', 'col-md-6'],
      'business_address' => ['প্রতিষ্ঠানের ঠিকানা', true, 255, 'text', 'দোকান নং, মার্কেট, রোড, উপজেলা, জেলা', 'col-12'],
      'phone' => ['মোবাইল নম্বর', true, 14, 'tel', '01XXXXXXXXX', 'col-md-6'],
      'experience' => ['ব্যাটারি ব্যবসার অভিজ্ঞতা কতদিন?', true, 60, 'text', 'যেমন: ৫ বছর', 'col-md-6'],
      'other_brands' => ['অন্য কোন কোন কোম্পানির ডিলার?', false, 255, 'text', 'কোম্পানির নামগুলো লিখুন, না থাকলে খালি রাখুন', 'col-12'],
  ];
  $bank = [
      'bank_name' => ['ব্যাংকের নাম', true, 120, 'text', '', 'col-md-6'],
      'bank_branch' => ['ব্যাংকের ব্রাঞ্চ', true, 120, 'text', '', 'col-md-6'],
      'account_name' => ['একাউন্টের নাম', true, 120, 'text', '', 'col-md-6'],
      'account_number' => ['একাউন্ট নম্বর', true, 30, 'text', '', 'col-md-6'],
      'routing_number' => ['রাউটিং নম্বর', false, 9, 'text', '৯ সংখ্যা', 'col-md-6'],
  ];
  $documents = [
      'photo' => ['পাসপোর্ট সাইজের ছবি', 'JPG, PNG বা WEBP, সর্বোচ্চ ২ MB', '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp'],
      'trade_license' => ['ট্রেড লাইসেন্স', 'ছবি বা PDF, সর্বোচ্চ ৫ MB', '.jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf'],
      'nid' => ['এন আই ডি', 'দুই পাশ এক ছবিতে বা PDF, সর্বোচ্চ ৫ MB', '.jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf'],
  ];
@endphp

@push('head')
@include('front.careers.partials.form-styles')
<style>
.ds{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:20px;align-items:start}
.ds-side{position:sticky;top:64px}
.ds-side ul{margin:0 0 4px;padding-left:1.1rem;color:#1f2937;line-height:1.8;font-size:14.5px}
.ds-side .btn-sf{width:100%}
#apply{scroll-margin-top:80px}
.cr-form fieldset{border:0;padding:0;margin:0 0 8px}
.cr-form legend{font-size:15px;font-weight:700;color:var(--second);border-bottom:1px solid var(--line);padding-bottom:8px;margin-bottom:14px;float:none;width:100%}
.ds-nominee{border:1px solid var(--line);border-radius:var(--r);padding:14px 14px 0;margin-bottom:14px}
.ds-nominee h3{font-size:14px;font-weight:700;margin:0 0 12px;color:var(--muted)}
.ds-yesno{display:flex;gap:10px;flex-wrap:wrap}
.ds-yesno label{display:flex;align-items:center;gap:8px;min-height:44px;padding:0 16px;border:1px solid var(--line-2);border-radius:var(--r);font-weight:500;margin:0;cursor:pointer}
.ds-yesno input{width:18px;height:18px;margin:0;accent-color:var(--accent)}
.cr-form .form-control{font-size:16px}
@media(max-width:991.98px){.ds{grid-template-columns:minmax(0,1fr)}.ds-side{position:static}}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    @if(dealers_enabled()){!! icon('chevron-right', 12) !!}<a href="{{ route('dealers') }}">Find a Dealer</a>@endif
    {!! icon('chevron-right', 12) !!}<span>Dealership Application</span>
  </nav>

  <header class="cr-head" lang="bn">
    <h1>ডিলারশিপের জন্য আবেদন</h1>
    <p>এস এফ এন্টারপ্রাইজের ডিলার হতে নিচের ফরমটি পূরণ করুন। আবেদন যাচাই করে আমাদের টিম আপনার সাথে যোগাযোগ করবে।</p>
  </header>

  <div class="ds">
    <section class="cr-box" id="apply" aria-labelledby="applyH" lang="bn">
      <h2 id="applyH">আবেদন ফরম</h2>
      @if(session('applied'))
        <div class="cr-ok" role="status">{!! icon('check', 18) !!}<span><b>আপনার আবেদন জমা হয়েছে।</b>ধন্যবাদ। যাচাই শেষে আমরা আপনাকে ফোন করব।</span></div>
      @else
        <p class="sub"><span class="text-danger">*</span> চিহ্নিত ঘরগুলো পূরণ করা বাধ্যতামূলক।</p>
        @if($errors->any())
          <div class="alert alert-danger" role="alert">কিছু তথ্য ঠিক নেই। লাল চিহ্নিত ঘরগুলো দেখে আবার জমা দিন। ফাইলগুলো আবার নির্বাচন করতে হবে।</div>
        @endif
        <form action="{{ route('dealership.store') }}" method="POST" enctype="multipart/form-data" class="cr-form" novalidate>
          @csrf
          <div class="cr-trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          @foreach(['প্রতিষ্ঠানের তথ্য' => $business, 'ব্যাংকের তথ্য' => $bank] as $legend => $fields)
            <fieldset>
              <legend>{{ $legend }}</legend>
              <div class="row">
                @foreach($fields as $name => [$label, $required, $max, $type, $placeholder, $col])
                  <div class="{{ $col }} mb-3">
                    <label for="ds-{{ $name }}">{{ $label }} @if($required)<span class="req">*</span>@endif</label>
                    <input type="{{ $type }}" id="ds-{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" class="form-control @error($name) is-invalid @enderror" maxlength="{{ $max }}" @if($placeholder) placeholder="{{ $placeholder }}" @endif @if($type === 'tel') inputmode="tel" autocomplete="tel" @endif @if(in_array($name, ['account_number', 'routing_number'])) inputmode="numeric" autocomplete="off" @endif @if($required) required @endif>
                    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                @endforeach
              </div>
            </fieldset>
          @endforeach

          <fieldset>
            <legend>আশেপাশের ডিলার</legend>
            <div class="mb-3">
              <span class="d-block fw-semibold mb-2" id="ds-nearby-q">আমাদের কোম্পানির অন্য কোন ডিলার আশেপাশে আছে কি? <span class="req text-danger">*</span></span>
              <div class="ds-yesno" role="radiogroup" aria-labelledby="ds-nearby-q">
                <label><input type="radio" name="has_nearby_dealer" value="1" @checked(old('has_nearby_dealer') === '1') required> হ্যাঁ</label>
                <label><input type="radio" name="has_nearby_dealer" value="0" @checked(old('has_nearby_dealer') === '0')> না</label>
              </div>
              @error('has_nearby_dealer')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label for="ds-nearby">ডিলার থাকলে কোথায় আছে?</label>
              <input type="text" id="ds-nearby" name="nearby_dealer_location" value="{{ old('nearby_dealer_location') }}" class="form-control @error('nearby_dealer_location') is-invalid @enderror" maxlength="255" placeholder="দোকানের নাম ও এলাকা">
              @error('nearby_dealer_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </fieldset>

          <fieldset>
            <legend>নমিনির তথ্য (দুই জন)</legend>
            @foreach([1 => 'প্রথম নমিনি', 2 => 'দ্বিতীয় নমিনি'] as $n => $heading)
              <div class="ds-nominee">
                <h3>{{ $heading }}</h3>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="ds-n{{ $n }}-name">নাম <span class="req">*</span></label>
                    <input type="text" id="ds-n{{ $n }}-name" name="nominee{{ $n }}_name" value="{{ old("nominee{$n}_name") }}" class="form-control @error("nominee{$n}_name") is-invalid @enderror" maxlength="120" required>
                    @error("nominee{$n}_name")<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="ds-n{{ $n }}-phone">মোবাইল নম্বর <span class="req">*</span></label>
                    <input type="tel" id="ds-n{{ $n }}-phone" name="nominee{{ $n }}_phone" value="{{ old("nominee{$n}_phone") }}" class="form-control @error("nominee{$n}_phone") is-invalid @enderror" maxlength="14" inputmode="tel" placeholder="01XXXXXXXXX" required>
                    @error("nominee{$n}_phone")<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-12 mb-3">
                    <label for="ds-n{{ $n }}-address">ঠিকানা <span class="req">*</span></label>
                    <input type="text" id="ds-n{{ $n }}-address" name="nominee{{ $n }}_address" value="{{ old("nominee{$n}_address") }}" class="form-control @error("nominee{$n}_address") is-invalid @enderror" maxlength="255" required>
                    @error("nominee{$n}_address")<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                </div>
              </div>
            @endforeach
          </fieldset>

          <fieldset>
            <legend>ডকুমেন্ট আপলোড</legend>
            @foreach($documents as $name => [$label, $hint, $accept])
              <div class="mb-3">
                <label for="ds-{{ $name }}">{{ $label }} <span class="req">*</span></label>
                <div class="cr-file">
                  <input type="file" id="ds-{{ $name }}" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" accept="{{ $accept }}" required>
                  <div class="hint">{{ $hint }}</div>
                </div>
                @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            @endforeach
          </fieldset>

          <label class="form-check mb-3">
            <input type="checkbox" name="agree" value="1" class="form-check-input @error('agree') is-invalid @enderror" {{ old('agree') ? 'checked' : '' }} required>
            <span class="form-check-label">আমি নিশ্চিত করছি যে উপরের সব তথ্য সঠিক।</span>
            @error('agree')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </label>
          <button type="submit" class="btn-sf" style="min-width:220px">আবেদন জমা দিন</button>
        </form>
      @endif
    </section>

    <aside class="ds-side" lang="bn">
      <div class="cr-box">
        <h2>যা যা লাগবে</h2>
        <ul>
          <li>পাসপোর্ট সাইজের ছবি</li>
          <li>ট্রেড লাইসেন্সের ছবি বা PDF</li>
          <li>এন আই ডি এর ছবি বা PDF</li>
          <li>ব্যাংক একাউন্টের তথ্য</li>
          <li>দুই জন নমিনির নাম, ঠিকানা ও মোবাইল</li>
        </ul>
        <p class="sub mt-2 mb-3">আপনার তথ্য ও ডকুমেন্ট শুধু ডিলারশিপ যাচাইয়ের কাজে ব্যবহার করা হবে।</p>
        @if($hotline)<a href="tel:{{ preg_replace('/[^\d+]/', '', $hotline) }}" class="btn-sf blue">{!! icon('phone-call', 16) !!} প্রশ্ন থাকলে কল করুন</a>@endif
      </div>
    </aside>
  </div>
</div>
@endsection
