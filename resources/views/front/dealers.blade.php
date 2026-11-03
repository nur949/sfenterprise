@extends('front.layout')

@section('title', 'Find a Dealer')
@section('meta_description', 'SF Enterprise battery dealers across Bangladesh: shop name, address and mobile number. Find the nearest shop that stocks Pollo Supreme and Nexcell batteries.')

@php
  $hotline = trim(explode(',', (string) setting('hotline'))[0] ?? '');
  // Bangladeshi mobile numbers can open WhatsApp; landlines cannot.
  $wa = function (?string $phone): ?string {
      $digits = preg_replace('/\D/', '', $phone);
      if (preg_match('/^(?:88)?(01[3-9]\d{8})$/', $digits, $m)) {
          return 'https://wa.me/88'.$m[1];
      }

      return null;
  };
  $filterUrl = fn (?string $d, ?string $t = null) => route('dealers', array_filter(['district' => $d, 'thana' => $t, 'q' => $q ?: null]));
@endphp

@push('head')
<style>
.dl-head{background:#fff;border-radius:var(--r);padding:20px 24px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.dl-head h1{font-size:26px;font-weight:700;margin:0 0 4px}
.dl-head p{margin:0;color:#4b5563;max-width:70ch}
.dl-head p[lang=bn]{margin-top:2px;font-size:15px}
.dl-tools{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:12px;align-items:center;margin-top:16px}
.dl-search{display:flex;max-width:520px}
.dl-apply{display:inline-flex;align-items:center;gap:6px;min-height:44px;font-weight:600;color:var(--accent)}
.dl-apply:hover{text-decoration:underline}
.dl-search input{flex:1;min-width:0;height:44px;border:1px solid var(--line-2);border-right:0;border-radius:var(--r) 0 0 var(--r);padding:0 12px;font-size:16px;font-family:var(--font);outline:none}
.dl-search input:focus{border-color:var(--second)}
.dl-search button{height:44px;padding:0 18px;border:0;border-radius:0 var(--r) var(--r) 0;background:var(--second);color:#fff;font-weight:600}
.dl-count{color:#4b5563;font-size:14px;white-space:nowrap}
.dl-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:14px}
.dl-chips a{display:inline-flex;align-items:center;gap:6px;min-height:36px;padding:0 12px;border:1px solid var(--line-2);border-radius:4px;background:#fff;font-size:14px;color:#374151}
.dl-chips a small{color:var(--muted);font-size:12px}
.dl-chips a:hover{border-color:var(--second);color:var(--second)}
.dl-chips a.on{background:var(--second);border-color:var(--second);color:#fff}
.dl-chips a.on small{color:rgba(255,255,255,.75)}
.dl-filter{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr) auto;gap:12px;align-items:end;margin-top:14px;background:#fff;border-radius:var(--r);padding:16px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.dl-filter label{display:block;margin:0}
.dl-filter label>span{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
.dl-filter select{width:100%;min-height:46px;padding:0 12px;border:1px solid var(--line-2);border-radius:var(--r);background:#fff;font-size:16px;color:var(--ink)}
.dl-filter select:disabled{background:var(--page);color:var(--muted)}
.dl-filter select:focus{outline:2px solid var(--second);outline-offset:1px}
.dl-filter button{min-height:46px;padding:0 18px;border:0;border-radius:var(--r);background:var(--second);color:#fff;font-weight:600}
@media(max-width:767.98px){.dl-filter{grid-template-columns:minmax(0,1fr)}}
#lsSwap[aria-busy=true]{opacity:.6;transition:opacity .15s}
.dl-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:16px}
.dl-near-h{font-size:20px;font-weight:700;color:var(--ink);margin:24px 0 0}
.dl-geo{display:flex;flex-wrap:wrap;align-items:center;gap:8px 14px;margin-top:12px}
.dl-geo-btn{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 16px;border:1px solid var(--accent);border-radius:var(--r);background:#fff;color:var(--accent);font-weight:600;font-size:15px}
.dl-geo-btn:hover{background:var(--accent);color:#fff}
.dl-geo-btn:disabled{opacity:.6;cursor:progress}
.dl-geo-msg{font-size:14px;color:#4b5563}
.dl-geo-msg:empty{display:none}
.dl-local{margin-top:16px;background:#fff;border:1px solid var(--line);border-left:3px solid var(--accent);border-radius:var(--r);padding:18px 20px}
.dl-local h2{font-size:20px;font-weight:700;color:var(--ink);margin:0 0 4px}
.dl-local>p{margin:0;color:#4b5563;font-size:15px}
.dl-local .dl-grid{margin-top:14px}
.dl-local-more{margin:14px 0 0}
.dl-local-none{margin:16px 0 0;padding:12px 16px;background:#fff;border:1px solid var(--line);border-radius:var(--r);color:#4b5563}
@media(max-width:575.98px){.dl-local{padding:14px}.dl-geo-btn{width:100%;justify-content:center}}
.dl-card{display:flex;flex-direction:column;background:#fff;border:1px solid var(--line);border-radius:var(--r)}
.dl-card .top{padding:16px 16px 12px;border-bottom:1px solid var(--line)}
.dl-card .loc{display:inline-block;margin-bottom:8px;padding:3px 8px;border-radius:4px;background:var(--accent-soft);color:var(--accent-2);font-size:12px;font-weight:600}
.dl-card h2{font-size:17px;font-weight:600;line-height:1.3;margin:0}
.dl-card .who{font-size:13.5px;color:var(--muted);margin-top:2px}
.dl-card dl{margin:0;padding:12px 16px;display:grid;align-content:start;grid-template-columns:20px minmax(0,1fr);gap:8px 10px;font-size:14px;flex:1}
.dl-card dt{color:var(--muted);padding-top:1px}
.dl-card dd{margin:0;color:#1f2937;overflow-wrap:anywhere}
.dl-card dd a:hover{color:var(--accent)}
.dl-card .acts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid var(--line)}
.dl-card .acts a{display:flex;align-items:center;justify-content:center;gap:6px;min-height:46px;font-size:14px;font-weight:600;color:var(--second)}
.dl-card .acts a+a{border-left:1px solid var(--line)}
.dl-card .acts a:hover{background:var(--second-soft)}
.dl-card .acts a.call{color:var(--accent)}
.dl-card .acts.two{grid-template-columns:repeat(2,minmax(0,1fr))}
.dl-card .acts.one{grid-template-columns:minmax(0,1fr)}
.dl-empty{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:40px 20px;text-align:center;color:#4b5563;margin-top:16px}
.dl-empty svg{color:var(--line-2);margin-bottom:10px}
.dl-empty h2{font-size:18px;color:var(--text);margin-bottom:6px}
.dl-cta{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:20px;padding:20px 24px;background:var(--main);color:#fff;border-radius:var(--r)}
.dl-cta h2{font-size:19px;font-weight:600;margin:0 0 2px}
.dl-cta p{margin:0;color:rgba(255,255,255,.7);font-size:14.5px}
@media(max-width:991.98px){.dl-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575.98px){
  .dl-head{padding:16px}
  .dl-head h1{font-size:22px}
  .dl-tools{grid-template-columns:minmax(0,1fr)}
  .dl-grid{grid-template-columns:minmax(0,1fr);gap:12px}
  .dl-cta{padding:18px 16px}
  .dl-cta .btn-sf{width:100%}
}
</style>
@endpush

@section('content')
<div class="container-xl container" x-data="catalog" @click="nav">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<span>Find a Dealer</span>
  </nav>

  <div class="dl-head">
    <h1 lang="bn">নিকটস্থ ডিলার</h1>
    <p>Shops across Bangladesh that stock SF Enterprise batteries. Pick your district and thana, then call the shop or get directions.</p>
    <p lang="bn">আপনার জেলা ও থানা বেছে নিন, তারপর দোকানে ফোন করুন বা ম্যাপে ঠিকানা দেখুন। বাংলা বা ইংরেজিতে খুঁজতে পারেন।</p>
    {{-- Asks the browser for the visitor's location on arrival; the button is the retry after "Block". --}}
    <div class="dl-geo" @if(! $district && $q === '' && ! request()->hasAny(['page', 'lat'])) data-geo-auto @endif>
      <button type="button" class="dl-geo-btn" @click="locate" :disabled="geoBusy">{!! icon('map-pin', 17) !!}<span lang="bn">আমার কাছের ডিলার দেখুন</span></button>
      <span class="dl-geo-msg" lang="bn" role="status" x-text="geoMsg"></span>
    </div>
    <div class="dl-tools">
      <form action="{{ route('dealers') }}" method="GET" class="dl-search" role="search" @submit="dealerSearch">
        <input type="search" name="q" value="{{ $q }}" placeholder="Shop, thana or district (বাংলা / English)" aria-label="Search dealers by shop, thana or district, in Bangla or English" aria-controls="lsSwap" autocomplete="off" @input="dealerType">
        <button type="submit">Search</button>
      </form>
      <a href="{{ route('dealership.apply') }}" class="dl-apply">Want to become a dealer? Apply online {!! icon('arrow-right', 15) !!}</a>
    </div>
  </div>

  <div id="lsSwap" :aria-busy="busyAttr">
    @if($local->isNotEmpty())
      <section class="dl-local" aria-labelledby="dlLocalH">
        <h2 id="dlLocalH" lang="bn">আপনার কাছের ডিলার, {{ $districts[$localDistrict] }}</h2>
        @if($myDistrict !== $localDistrict)
          <p lang="bn">{{ $districts[$myDistrict] }} জেলায় এখনো ডিলার নেই। সবচেয়ে কাছের জেলা {{ $districts[$localDistrict] }} এর দোকানগুলো দেখানো হলো।</p>
        @else
          <p lang="bn">আপনার লোকেশন অনুযায়ী {{ $districts[$localDistrict] }} জেলার {{ $districtCounts[$localDistrict] }}টি দোকান। অন্য এলাকার জন্য নিচে খুঁজুন।</p>
        @endif
        <div class="dl-grid">
          @foreach($local as $dealer)
            @include('front.partials.dealer-card')
          @endforeach
        </div>
        @if(($districtCounts[$localDistrict] ?? 0) > $local->count())
          <p class="dl-local-more"><a href="{{ $filterUrl($localDistrict) }}" data-nav class="link-sf">See all {{ $districtCounts[$localDistrict] }} dealers in {{ $localDistrict }} {!! icon('arrow-right', 14) !!}</a></p>
        @endif
      </section>
      <h2 class="dl-near-h" lang="bn">সব ডিলার খুঁজুন</h2>
    @elseif(request()->has('lat'))
      <p class="dl-local-none" lang="bn">আপনার লোকেশন বাংলাদেশের বাইরে দেখাচ্ছে। জেলা বা থানা বেছে নিন।</p>
    @endif
    <form action="{{ route('dealers') }}" method="GET" class="dl-filter" @submit="dealerSearch">
      {{-- Keeps the search when the page is used without JavaScript; with it, the search box is read directly. --}}
      @if($q !== '')<input type="hidden" name="q" value="{{ $q }}">@endif
      <label>
        <span>District <span lang="bn">/ জেলা</span></span>
        <select name="district" @change="filterChange">
          <option value="">All 64 districts ({{ $districtCounts->sum() }} dealers)</option>
          @foreach($districts as $name => $bn)
            <option value="{{ $name }}" @selected($district === $name)>{{ $name }}, {{ $bn }}@if($n = $districtCounts[$name] ?? 0) ({{ $n }})@endif</option>
          @endforeach
        </select>
      </label>
      <label>
        <span>Thana <span lang="bn">/ থানা</span></span>
        <select name="thana" @change="filterChange" @disabled(! $district)>
          <option value="">{{ $district ? 'All thanas in '.$district : 'Pick a district first' }}</option>
          @foreach($thanas as $name => $bn)
            <option value="{{ $name }}" @selected($thana === $name)>{{ $name }}, {{ $bn }}@if($n = $thanaCounts[$name] ?? 0) ({{ $n }})@endif</option>
          @endforeach
        </select>
      </label>
      <button type="submit">Show dealers</button>
    </form>

    @if($dealers->isEmpty())
      <div class="dl-empty">
        {!! icon('map-pin', 40) !!}
        @if($q !== '')
          <h2>No dealer matches "{{ $q }}"@if($thana || $district) in {{ $thana ?: $district }}@endif</h2>
        @elseif($thana)
          <h2>No dealer in {{ $thana }} yet</h2>
        @elseif($district)
          <h2>No dealer in {{ $district }} yet</h2>
        @else
          <h2>Dealer list coming soon</h2>
        @endif
        @if($thana && ($districtCounts[$district] ?? 0) > 0)
          <p class="mb-2"><a href="{{ $filterUrl($district) }}" data-nav class="link-sf">See all {{ $districtCounts[$district] }} dealers in {{ $district }} {!! icon('arrow-right', 14) !!}</a></p>
        @endif
        <p class="mb-3">Call us and we will tell you the nearest shop that has your battery.</p>
        @if($hotline)<a href="tel:{{ preg_replace('/[^\d+]/', '', $hotline) }}" class="btn-sf">{!! icon('phone-call', 16) !!} Call {{ $hotline }}</a>@endif
      </div>
      @if($nearby->isNotEmpty())
        <h2 class="dl-near-h">Dealers elsewhere in {{ $nearDistrict }}</h2>
        <div class="dl-grid">
          @foreach($nearby as $dealer)
            @include('front.partials.dealer-card')
          @endforeach
        </div>
      @endif
    @else
      <div class="dl-grid">
        @foreach($dealers as $dealer)
          @include('front.partials.dealer-card')
        @endforeach
      </div>
      <div class="mt-4">{{ $dealers->links() }}</div>
    @endif
  </div>

</div>

@include('front.partials.dealer-promise')

<div class="container-xl container">
  <div class="dl-cta">
    <div>
      <h2>Want to sell our batteries?</h2>
      <p>Shops, garages and installers get dealer pricing and regular stock from our office.</p>
    </div>
    @if(prices_hidden())
      <a href="{{ route('dealership.apply') }}" class="btn-sf">Apply to become a dealer</a>
    @else
      <a href="{{ route('collection', 'wholesale') }}" class="btn-sf">Dealer price list</a>
    @endif
  </div>
</div>
@endsection
