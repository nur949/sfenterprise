@extends('front.layout')

@section('title', 'Compare Batteries')

@push('head')
<style>
.cmp{background:#fff;border-radius:var(--r);padding:20px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.cmp h1{font-size:22px;font-weight:700;margin:0 0 4px}
.cmp .sub{color:#4b5563;margin:0 0 18px;font-size:14.5px}
.cmp-pick{display:grid;grid-template-columns:repeat(3,minmax(0,1fr)) auto;gap:12px;align-items:end;margin-bottom:20px}
.cmp-pick label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
.cmp-table{width:100%;border-collapse:separate;border-spacing:0;font-size:14.5px;table-layout:fixed;min-width:560px}
.cmp-table th,.cmp-table td{padding:12px 14px;border-bottom:1px solid var(--line);vertical-align:top;text-align:left}
.cmp-table thead th{background:var(--second-soft);color:var(--second);font-weight:600}
.cmp-table thead th:first-child{border-radius:var(--r) 0 0 var(--r)}
.cmp-table thead th:last-child{border-radius:0 var(--r) var(--r) 0}
.cmp-table tbody th{width:22%;font-weight:500;color:#6b7280}
.cmp-table tbody tr:hover td,.cmp-table tbody tr:hover th{background:var(--page)}
.cmp-prod{display:flex;flex-direction:column;gap:8px}
.cmp-prod figure{margin:0;background:var(--page);border-radius:var(--r-lg);aspect-ratio:1/1;padding:16px;display:flex;align-items:center;justify-content:center;max-width:180px}
.cmp-prod figure img{width:100%;height:100%;object-fit:contain}
.cmp-prod a.name{font-weight:600;line-height:1.35}
.cmp-prod a.name:hover{color:var(--accent);text-decoration:underline}
.cmp-prod .price{color:var(--accent);font-weight:700;font-size:17px}
.cmp-prod form{margin:0}
.cmp-prod .btn-sf{width:100%;max-width:180px}
@media(max-width:767.98px){
  .cmp{padding:14px}
  .cmp-pick{grid-template-columns:minmax(0,1fr)}
}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<span>Compare</span>
  </nav>

  <div class="cmp">
    <h1>Battery Comparison</h1>
    <p class="sub">Pick up to three batteries to see capacity, warranty and price side by side.</p>

    <form action="{{ route('compare') }}" method="GET" class="cmp-pick">
      @for($i = 0; $i < 3; $i++)
        <div>
          <label for="cmpP{{ $i }}">Battery {{ $i + 1 }}</label>
          <select name="p[]" id="cmpP{{ $i }}" class="form-select">
            <option value="">Select a battery</option>
            @foreach($choices as $group => $items)
              <optgroup label="{{ $group }}">
                @foreach($items as $c)
                  <option value="{{ $c->slug }}" @selected(($slugs[$i] ?? null) === $c->slug)>{{ $c->name }}</option>
                @endforeach
              </optgroup>
            @endforeach
          </select>
        </div>
      @endfor
      <button type="submit" class="btn-sf blue">Compare</button>
    </form>

    @if($picked->isEmpty())
      <div class="sf-empty" style="box-shadow:none">
        {!! icon('compare', 40) !!}
        <h2>Nothing to compare yet</h2>
        <p>Choose two or three batteries above, or use the comparisons on the home page.</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="cmp-table">
          <thead>
            <tr><th>Model</th>@foreach($picked as $p)<th>{{ $p->name }}</th>@endforeach</tr>
          </thead>
          <tbody>
            <tr>
              <th>Product</th>
              @foreach($picked as $p)
                <td>
                  <div class="cmp-prod">
                    <figure><img src="{{ $p->image_url }}" alt="" width="300" height="300" loading="lazy"></figure>
                    <a href="{{ route('product', $p->slug) }}" class="name">{{ $p->name }}</a>
                    @if(prices_hidden())
                      @if(dealers_enabled())
                        <a href="{{ route('dealers') }}" class="btn-sf soft sm" lang="bn">নিকটস্থ ডিলার</a>
                      @elseif($askLine = trim(explode(',', (string) setting('hotline'))[0] ?? ''))
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $askLine) }}" class="btn-sf soft sm" lang="bn">দাম জানতে ফোন করুন</a>
                      @endif
                    @else
                    <span class="price">{{ bdt($p->price) }}</span>
                    <form action="{{ route('cart.add', $p) }}" method="POST" x-data="ajaxForm" data-ajax="json" @submit.prevent="send" :aria-busy="busyAttr">
                      @csrf
                      <button type="submit" name="buy_now" value="1" class="btn-sf soft sm" @disabled($p->stock < 1)>{{ $p->stock < 1 ? 'Out of Stock' : 'Buy Now' }}</button>
                    </form>
                    @endif
                  </div>
                </td>
              @endforeach
            </tr>
            @foreach($labels as $label)
              <tr>
                <th>{{ $label }}</th>
                @foreach($picked as $p)<td>{{ $p->specRows()[$label] ?? '-' }}</td>@endforeach
              </tr>
            @endforeach
            @unless(prices_hidden())
            <tr>
              <th>Regular price</th>
              @foreach($picked as $p)<td>{{ bdt($p->regular_price) }}</td>@endforeach
            </tr>
            @endunless
            <tr>
              <th>Availability</th>
              @foreach($picked as $p)<td>{{ $p->stock > 0 ? 'In stock' : 'Out of stock' }}</td>@endforeach
            </tr>
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
