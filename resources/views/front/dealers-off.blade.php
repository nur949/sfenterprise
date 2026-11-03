@extends('front.layout')

@section('title', 'Dealer system closed | '.setting('site_name', 'SF Enterprise'))

@push('head')
<meta name="robots" content="noindex">
<style>
.doff{max-width:720px;margin:0 auto;padding:clamp(40px,8vw,88px) 0}
.doff-box{background:#fff;border:1px solid var(--line);border-left:4px solid var(--accent);border-radius:var(--r);padding:clamp(24px,5vw,40px)}
.doff-icon{display:inline-flex;color:var(--accent);margin-bottom:14px}
.doff h1{font-size:clamp(22px,4vw,30px);font-weight:700;margin:0 0 10px;line-height:1.3}
.doff p{color:var(--muted);margin:0 0 22px;max-width:60ch;font-size:15.5px}
.doff-acts{display:flex;flex-wrap:wrap;gap:10px}
.doff-acts .btn-sf{min-height:44px}
@media(max-width:575.98px){
  .doff-acts .btn-sf{flex:1 1 100%;justify-content:center}
}
</style>
@endpush

@section('content')
@php
  $hotline = trim(explode(',', (string) setting('hotline'))[0] ?? '');
@endphp
<section class="container-xl container">
  <div class="doff">
    <div class="doff-box" lang="bn">
      <span class="doff-icon" aria-hidden="true">{!! icon('map-pin', 32) !!}</span>
      <h1>ডিলার সিস্টেম এই মুহূর্তে বন্ধ আছে</h1>
      <p>ডিলার খোঁজা ও ডিলার প্রাইস সাময়িকভাবে বন্ধ রাখা হয়েছে। ব্যাটারি কিনতে বা কোনো তথ্য জানতে আমাদের হটলাইনে ফোন করুন।</p>
      <div class="doff-acts">
        @if($hotline)<a href="tel:{{ preg_replace('/[^\d+]/', '', $hotline) }}" class="btn-sf">{!! icon('phone-call', 17) !!} Call {{ $hotline }}</a>@endif
        <a href="{{ route('dealership.apply') }}" class="btn-sf">ডিলারশিপের জন্য আবেদন করুন</a>
        <a href="{{ route('categories') }}" class="btn-sf soft">{!! icon('battery', 17) !!} ব্যাটারি দেখুন</a>
        <a href="{{ route('home') }}" class="btn-sf soft">হোম পেজ</a>
      </div>
    </div>
  </div>
</section>
@endsection
