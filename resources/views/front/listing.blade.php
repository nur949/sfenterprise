@extends('front.layout')

@section('title', $title)

@php
  // Build a URL for the current listing with some query params changed (null removes one).
  $q = function (array $changes) {
      $params = array_merge(request()->except('page'), $changes);
      $params = array_filter($params, fn ($v) => $v !== null && $v !== '');
      return url()->current().($params ? '?'.http_build_query($params) : '');
  };
  $catUrl = fn ($c) => $catMode === 'filter' ? $q(['cat' => $c->slug]) : route('category', $c->slug);
  $allUrl = $catMode === 'filter' ? $q(['cat' => null]) : $rootUrl;
  [$h1, $h2] = isset($category) ? [$category->name, null] : array_pad(explode('|', $heroTitle, 2), 2, null);
  $curMin = request('min', 0);
  $curMax = request('max', $maxPrice);
  $pricesOff = prices_hidden();
  $sorts = ['' => 'Newest first', 'popular' => 'Most viewed', 'rating' => 'Top rated', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'capacity' => 'Capacity: low to high'];
  if ($pricesOff) {
      unset($sorts['price_asc'], $sorts['price_desc']);
  }
  $active = collect([
      ! $pricesOff && (request('min') !== null || request('max') !== null) ? ['Price', $q(['min' => null, 'max' => null])] : null,
      request('size') ? ['Size '.request('size'), $q(['size' => null])] : null,
      request('color') ? ['Colour', $q(['color' => null])] : null,
      request('brand') ? [request('brand'), $q(['brand' => null])] : null,
      isset($capacityRanges[(string) request('ah')]) ? [$capacityRanges[(string) request('ah')][2], $q(['ah' => null])] : null,
      $catMode === 'filter' && request('cat') ? ['Category', $q(['cat' => null])] : null,
  ])->filter();
  $hotline = trim(explode(',', (string) setting('hotline'))[0] ?? '');
@endphp

@push('head')
<style>
.ls-head{border-bottom:1px solid var(--line);padding-bottom:24px}
.ls-head h1{font-size:clamp(34px,4.4vw,52px);font-weight:700;line-height:1;color:var(--ink);margin:14px 0 10px}
.ls-head h1 span{color:var(--red)}
.ls-head p{color:var(--muted);max-width:62ch;margin:0;font-size:16px}
.ls-pills{display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;margin-top:20px;padding-bottom:2px}
.ls-pills::-webkit-scrollbar{display:none}
.ls-pills a{display:inline-flex;align-items:center;gap:.45rem;min-height:40px;padding:0 14px;border:1px solid var(--line-2);border-radius:var(--r);font-size:14px;font-weight:500;color:var(--ink);white-space:nowrap}
.ls-pills a svg{color:var(--muted)}
.ls-pills a:hover{border-color:var(--ink)}
.ls-pills a.on{background:var(--ink);border-color:var(--ink);color:#fff}
.ls-pills a.on svg{color:var(--volt)}

.ls-body{display:grid;grid-template-columns:240px minmax(0,1fr);gap:36px;align-items:start;margin-top:28px}
.ls-side .blk{padding:0 0 22px;margin-bottom:22px;border-bottom:1px solid var(--line)}
.ls-side .blk:last-child{border-bottom:0}
.ls-side h2{font-family:var(--font);font-size:13px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;color:var(--muted);margin:0 0 14px}
.ls-cats a{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:9px 0;font-size:15px;color:var(--ink-3)}
.ls-cats a:hover{color:var(--ink)}
.ls-cats a.on{color:var(--red);font-weight:600}
.sf-range{position:relative;height:24px}
.sf-range input{position:absolute;left:0;right:0;top:0;width:100%;pointer-events:none;-webkit-appearance:none;appearance:none;background:none;height:24px;margin:0}
.sf-range input::-webkit-slider-thumb{pointer-events:auto;-webkit-appearance:none;width:20px;height:20px;border-radius:50%;background:#fff;border:2px solid var(--ink);cursor:pointer;position:relative;z-index:2}
.sf-range input::-moz-range-thumb{pointer-events:auto;width:16px;height:16px;border-radius:50%;background:#fff;border:2px solid var(--ink);cursor:pointer}
.sf-range .track{position:absolute;top:10px;left:0;right:0;height:3px;background:var(--line);border-radius:2px}
.sf-range .fill{position:absolute;top:10px;height:3px;background:var(--ink);border-radius:2px}
.sf-range-lbl{display:flex;justify-content:space-between;font-size:13.5px;margin:8px 0 14px;color:var(--ink);font-weight:500}
.ls-chips{display:flex;flex-wrap:wrap;gap:6px}
.ls-chips a{border:1px solid var(--line-2);font-size:13px;padding:7px 10px;border-radius:4px;line-height:1.2;color:var(--ink-3)}
.ls-chips a:hover{border-color:var(--ink)}
.ls-chips a.on{background:var(--ink);border-color:var(--ink);color:#fff}
.ls-swatches{display:flex;flex-wrap:wrap;gap:10px}
.ls-swatches a{width:26px;height:26px;border-radius:50%;box-shadow:0 0 0 2px #fff,0 0 0 3px var(--line-2)}
.ls-swatches a.on{box-shadow:0 0 0 2px #fff,0 0 0 4px var(--ink)}
.ls-help{background:var(--soft);border-radius:var(--r-lg);padding:18px;font-size:14px;color:var(--ink-3)}
.ls-help b{display:block;font-family:var(--display);font-size:20px;color:var(--ink);font-weight:600;margin-bottom:4px}
.ls-help a{display:inline-flex;align-items:center;gap:.4rem;margin-top:10px;font-weight:600;color:var(--red)}

.ls-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px;flex-wrap:wrap}
.ls-bar .count{color:var(--muted);font-size:14.5px}
.ls-bar .count b{color:var(--ink)}
.ls-tools{display:flex;align-items:center;gap:8px}
.ls-tools label{font-size:14px;color:var(--muted)}
.ls-tools select{min-height:42px;border:1px solid var(--line-2);border-radius:var(--r);font-size:15px;padding:0 34px 0 12px;font-family:var(--font);background-color:#fff}
.ls-filter-btn{display:none;align-items:center;gap:.4rem;min-height:42px;padding:0 14px;border:1px solid var(--line-2);border-radius:var(--r);background:#fff;font-weight:600;font-size:14px;font-family:var(--font)}
.ls-active{display:flex;flex-wrap:wrap;gap:6px;margin:-6px 0 18px}
.ls-active a{display:inline-flex;align-items:center;gap:.35rem;font-size:13px;background:var(--soft);padding:6px 10px;border-radius:4px;color:var(--ink)}
.ls-active a:hover{background:var(--soft-2)}

@media(min-width:1200px){.ls-main .pgrid{grid-template-columns:repeat(3,minmax(0,1fr))}}
.ls-drawer-hd,.ls-overlay{display:none}
#lsSwap[aria-busy=true] .ls-main{opacity:.5;pointer-events:none;transition:opacity .15s}
@media(max-width:991.98px){
  .ls-body{grid-template-columns:minmax(0,1fr);margin-top:20px}
  .ls-filter-btn{display:inline-flex}
  .ls-side-wrap{position:fixed;top:0;left:0;bottom:0;width:min(320px,88vw);background:#fff;z-index:1100;overflow-y:auto;transform:translateX(-100%);visibility:hidden;transition:transform .2s ease,visibility .2s}
  .ls-side-wrap.open{transform:none;visibility:visible}
  .ls-drawer-hd{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-bottom:1px solid var(--line);position:sticky;top:0;background:#fff;z-index:1}
  .ls-drawer-hd button{width:44px;height:44px;border:1px solid var(--line);border-radius:var(--r);background:#fff;display:flex;align-items:center;justify-content:center}
  .ls-overlay{display:block;position:fixed;inset:0;background:rgba(22,24,29,.5);z-index:1090}
  .ls-side{padding:20px}
}
@media(max-width:575.98px){
  .ls-tools label{display:none}
  .ls-bar{gap:10px}
  .ls-tools{width:100%}
  .ls-tools select{flex:1;min-width:0}
}
/* store look: white boxes for the header, filters and toolbar */
.ls-head{background:#fff;border:0;border-radius:var(--r-lg);padding:20px 24px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.ls-head h1{font-size:clamp(24px,2.6vw,32px);line-height:1.15;margin:4px 0 6px}
.ls-head p{font-size:14.5px}
.ls-body{gap:20px;margin-top:16px}
.ls-side .blk{background:#fff;border:0;border-radius:var(--r-lg);padding:16px;margin-bottom:14px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.ls-side .blk:last-child{border:0}
.ls-side h2{color:var(--text);border-bottom:1px solid var(--line);padding-bottom:10px}
.ls-cats a.on{color:var(--accent)}
.ls-chips a:hover{border-color:var(--second);color:var(--second)}
.ls-chips a.on,.ls-pills a.on{background:var(--second);border-color:var(--second);color:#fff}
.ls-pills a:hover{border-color:var(--second)}
.ls-bar{background:#fff;border-radius:var(--r-lg);padding:8px 14px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.ls-help{background:#fff;box-shadow:0 1px 2px rgba(16,24,40,.06)}
@media(max-width:575.98px){.ls-head{padding:16px}}
</style>
@endpush

@section('content')
<div class="container-xl container" x-data="catalog" @click="nav" @sf:nav="navTo">
 <div id="lsSwap" :aria-busy="busyAttr">
  <header class="ls-head">
    <nav class="sf-crumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>{!! icon('chevron-right', 12) !!}
      @if(isset($category) && $category->parent)<a href="{{ route('category', $category->parent->slug) }}">{{ $category->parent->name }}</a>{!! icon('chevron-right', 12) !!}@endif
      <span>{{ $title }}</span>
    </nav>
    <h1>{{ $h1 }}@if($h2) <span>{{ $h2 }}</span>@endif</h1>
    <p>{{ $blurb }}</p>

    @if($filterCats->isNotEmpty())
    <nav class="ls-pills" aria-label="Browse by use">
      <a href="{{ $allUrl }}" data-nav class="{{ $activeCat ? '' : 'on' }}">{!! icon($icon, 16) !!} All {{ $catMode === 'filter' ? '' : $rootLabel }}</a>
      @foreach($filterCats as $fc)
        <a href="{{ $catUrl($fc) }}" data-nav class="{{ $activeCat === $fc->slug ? 'on' : '' }}">{!! icon($fc->icon_key, 16) !!} {{ $fc->name }}</a>
      @endforeach
    </nav>
    @endif
  </header>

  <div class="ls-body">
    {{-- Filters (drawer below lg) --}}
    <div class="ls-overlay" x-show="filters" x-cloak @click="closeFilters"></div>
    <aside class="ls-side-wrap" :class="sideCls" id="lsFilters" aria-label="Filters">
      <div class="ls-drawer-hd">
        <strong>Filters</strong>
        <button type="button" @click="closeFilters" aria-label="Close filters">{!! icon('x', 22) !!}</button>
      </div>
      <div class="ls-side">
        <div class="blk ls-cats">
          <h2>Battery type</h2>
          @foreach(\App\Models\Category::menu() as $mc)
            @php $on = $activeCat === $mc->slug || (isset($category) && ($category->id === $mc->id || $category->parent_id === $mc->id)); @endphp
            <a href="{{ $catMode === 'filter' ? $q(['cat' => $mc->slug]) : route('category', $mc->slug) }}" data-nav class="{{ $on ? 'on' : '' }}">{{ $mc->name }} {!! icon('chevron-right', 14) !!}</a>
          @endforeach
        </div>

        @if($brands->count() > 1)
        <div class="blk">
          <h2>Brand</h2>
          <div class="ls-chips">
            @foreach($brands as $b)
              @php $on = request('brand') === $b; @endphp
              <a href="{{ $q(['brand' => $on ? null : $b]) }}" data-nav class="{{ $on ? 'on' : '' }}">{{ $b }}</a>
            @endforeach
          </div>
        </div>
        @endif

        <div class="blk">
          <h2>Capacity</h2>
          <div class="ls-chips">
            @foreach($capacityRanges as $key => [$lo, $hi, $label])
              @php $on = (string) request('ah') === $key; @endphp
              <a href="{{ $q(['ah' => $on ? null : $key]) }}" data-nav class="{{ $on ? 'on' : '' }}">{{ $label }}</a>
            @endforeach
          </div>
        </div>

        @unless($pricesOff)
        <div class="blk">
          <h2>Price</h2>
          <form method="GET" action="{{ url()->current() }}" id="priceForm" @submit.prevent>
            @foreach(request()->except(['min', 'max', 'page']) as $k => $v)
              @if(is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
            @endforeach
            <div x-data="priceRange" data-max="{{ $maxPrice }}" data-min="{{ $curMin }}" data-cur="{{ $curMax }}">
              <div class="sf-range">
                <div class="track"></div><div class="fill" :style="fillStyle"></div>
                <input type="range" name="min" min="0" max="{{ $maxPrice }}" step="500" value="{{ $curMin }}" :value="min" @input="setMin" @change="apply" aria-label="Minimum price">
                <input type="range" name="max" min="0" max="{{ $maxPrice }}" step="500" value="{{ $curMax }}" :value="max" @input="setMax" @change="apply" aria-label="Maximum price">
              </div>
              <div class="sf-range-lbl"><span x-text="minLabel">৳{{ number_format($curMin) }}</span><span x-text="maxLabel">৳{{ number_format($curMax) }}{{ (int) $curMax >= $maxPrice ? '+' : '' }}</span></div>
            </div>
          </form>
          <div class="ls-chips">
            @foreach($priceRanges as [$lo, $hi, $label])
              @php $on = (string) request('min') === (string) $lo && (string) request('max') === (string) $hi; @endphp
              <a href="{{ $on ? $q(['min' => null, 'max' => null]) : $q(['min' => $lo, 'max' => $hi]) }}" data-nav class="{{ $on ? 'on' : '' }}">{{ $label }}</a>
            @endforeach
          </div>
        </div>
        @endunless

        @if($colors->isNotEmpty())
        <div class="blk">
          <h2>Colour</h2>
          <div class="ls-swatches">
            @foreach($colors as $c)
              @php $on = request('color') === $c; @endphp
              <a href="{{ $q(['color' => $on ? null : $c]) }}" data-nav class="{{ $on ? 'on' : '' }}" style="background:{{ $c }}" aria-label="Colour {{ $c }}"></a>
            @endforeach
          </div>
        </div>
        @endif

        <div class="blk">
          <div class="ls-help">
            <b>Not sure which one?</b>
            Tell us your IPS, vehicle or solar setup and we will suggest the right capacity.
            @if($hotline)<br><a href="tel:{{ preg_replace('/[^\d+]/', '', $hotline) }}">{!! icon('phone-call', 15) !!} {{ $hotline }}</a>@endif
          </div>
        </div>
      </div>
    </aside>

    <div class="ls-main" id="lsProducts">
      <div class="ls-bar">
        <div class="count"><b>{{ $products->total() }}</b> {{ \Illuminate\Support\Str::plural('battery', $products->total()) }}</div>
        <div class="ls-tools">
          <button type="button" class="ls-filter-btn" @click="openFilters" aria-controls="lsFilters" :aria-expanded="filtersExpanded">{!! icon('sliders', 16) !!} Filters</button>
          <label for="lsSort">Sort</label>
          <select id="lsSort" aria-label="Sort batteries" @change="sortChange">
            @foreach($sorts as $key => $label)
              <option value="{{ $q(['sort' => $key ?: null]) }}" @selected((string) request('sort') === (string) $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>

      @if($active->isNotEmpty())
        <div class="ls-active">
          @foreach($active as [$label, $url])
            <a href="{{ $url }}" data-nav aria-label="Remove {{ $label }} filter">{{ $label }} {!! icon('x', 13) !!}</a>
          @endforeach
        </div>
      @endif

      @if($products->isEmpty())
        <div class="sf-empty">
          {!! icon('battery', 44) !!}
          <h2>No batteries match</h2>
          <p>Try a wider price range, or call us and we will check stock for you.</p>
          <a href="{{ $allUrl }}" data-nav class="btn-sf dark">Clear filters</a>
        </div>
      @else
        <div class="pgrid">
          @foreach($products as $product)
            @include('front.partials.product-card', ['product' => $product])
          @endforeach
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
      @endif
    </div>
  </div>
 </div>
</div>
@endsection
