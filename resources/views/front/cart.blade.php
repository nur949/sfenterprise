@extends('front.layout')

@section('title', 'Shopping Cart')

@php
  $discount = $coupon['discount'] ?? 0;
  $savings = 0;
  foreach ($items as $it) {
      $p = $products[$it['id']] ?? null;
      if ($p && $p->regular_price > $it['price']) {
          $savings += ($p->regular_price - $it['price']) * $it['qty'];
      }
  }
@endphp

@push('head')
<style>
.ct{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,2fr);gap:20px;align-items:start}
.ct-main{background:#fff;border-radius:var(--r);padding:16px}
.ct-main h1,.ct-sum h2{font-size:30px;font-weight:700;margin:0}
.ct-table{width:100%;margin:20px 0;border-collapse:separate;border-spacing:0;font-size:14px;min-width:520px}
.ct-table thead th{background:var(--page);font-weight:600;font-size:13px;color:#4b5563;padding:12px 16px;text-align:left}
.ct-table thead th:first-child{border-radius:var(--r) 0 0 var(--r)}
.ct-table thead th:last-child{border-radius:0 var(--r) var(--r) 0}
.ct-table td{padding:12px 16px;border-bottom:1px solid var(--line);vertical-align:middle}
.ct-table tbody tr:hover td{background:var(--page)}
.ct-prod{display:flex;align-items:center;gap:12px}
.ct-prod img{flex:0 0 48px;width:48px;height:48px;object-fit:contain;padding:4px;border-radius:12px;background:#fff}
.ct-prod a{font-weight:700;line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ct-prod a:hover{text-decoration:underline}
.ct-prod small{display:block;font-size:12.5px;color:var(--muted);font-weight:400;margin-top:2px}
.ct-qty{display:flex;align-items:center;gap:12px}
.ct-step{display:flex;align-items:center;border:1px solid var(--line-2);border-radius:var(--r);height:40px;overflow:hidden}
.ct-step button{width:32px;height:100%;border:0;background:#fff;font-size:16px}
.ct-step button:hover{background:var(--page)}
.ct-step span{min-width:28px;text-align:center;font-weight:600}
.ct-del{width:40px;height:40px;border:0;border-radius:var(--r);background:#f43f5e;color:#fff;display:flex;align-items:center;justify-content:center}
.ct-del:hover{background:#e11d48}
.ct-table .num{white-space:nowrap}
.ct-sum{position:sticky;top:56px;background:#fff;border-radius:var(--r);padding:16px}
.ct-sum h2{margin-bottom:20px}
.ct-row{display:flex;justify-content:space-between;gap:8px;margin-bottom:12px;font-size:16px}
.ct-row span{color:rgba(0,0,0,.6)}
.ct-row b{font-weight:700}
.ct-row.save b{color:var(--ok)}
.ct-coupon{display:flex;margin:4px 0 14px}
.ct-coupon input{flex:1;min-width:0;height:44px;border:1px solid var(--line-2);border-right:0;border-radius:var(--r) 0 0 var(--r);padding:0 12px;font-size:16px;font-family:var(--font);outline:none}
.ct-coupon button{height:44px;padding:0 16px;border:0;border-radius:0 var(--r) var(--r) 0;background:var(--second);color:#fff;font-weight:600}
.ct-coupon.applied{justify-content:space-between;align-items:center;border:1px dashed var(--ok);border-radius:var(--r);padding:8px 10px;color:var(--ok);font-weight:600;font-size:14px}
.ct-coupon.applied button{height:auto;padding:0;background:none;color:var(--accent);font-weight:500}
.ct-sum .btn-sf{width:100%;min-height:48px}
.ct-sum .mob-tot{display:none}
.ct-empty{text-align:center;padding:24px 0}
.ct-empty svg{color:var(--line-2);margin:20px 0}
.ct-empty h2{font-size:16px;font-weight:400;margin-bottom:20px}
#cartRoot:has(form[aria-busy=true]) .ct{opacity:.6;transition:opacity .15s}

@media(max-width:767.98px){
  .ct{grid-template-columns:minmax(0,1fr)}
  .ct-main h1{font-size:20px}
  .ct-table{min-width:0;margin:14px 0}
  .ct-table th,.ct-table td{padding:10px 8px}
  .ct-table th.unit,.ct-table td.unit{display:none}
  .st-fabs{bottom:148px}
  /* Summary becomes a bar fixed above the bottom dock */
  .ct-sum{position:fixed;top:auto;left:0;right:0;bottom:64px;z-index:1030;border-radius:var(--r) var(--r) 0 0;box-shadow:0 -4px 6px -1px rgba(0,0,0,.1);display:flex;align-items:center;justify-content:flex-end;gap:16px;padding:12px 16px}
  .ct-sum h2,.ct-sum .ct-row,.ct-sum .ct-coupon{display:none}
  .ct-sum .mob-tot{display:flex;gap:8px;font-size:14px}
  .ct-sum .mob-tot span{color:rgba(0,0,0,.6)}
  .ct-sum .btn-sf{width:auto}
  main{padding-bottom:72px}
}
@media(max-width:479.98px){
  .ct-prod img{display:none}
}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<span>Cart</span>
  </nav>

  <div id="cartRoot">
  @if(empty($items))
    <div class="ct-main">
      <h1>Shopping Cart</h1>
      <div class="ct-empty">
        {!! icon('cart', 96) !!}
        <h2>Shopping Cart is Empty!</h2>
        <a href="{{ route('home') }}" class="btn-sf blue">Start Shopping</a>
      </div>
    </div>
  @else
    <div class="ct">
      <div class="ct-main">
        <h1>Shopping Cart</h1>
        <div class="table-responsive">
          <table class="ct-table">
            <thead>
              <tr><th>Product</th><th>Quantity</th><th class="unit">Unit Price</th><th>Total</th></tr>
            </thead>
            <tbody>
              @foreach($items as $item)
                @php $opts = array_values(array_diff($item['options'], ['With acid', 'Without acid', 'With electrolyte', 'Without electrolyte'])); @endphp
                <tr>
                  <td>
                    <div class="ct-prod">
                      <img src="{{ $item['image'] }}" alt="" width="48" height="48">
                      <div>
                        <a href="{{ route('product', $item['slug']) }}">{{ $item['name'] }}</a>
                        @if($opts)<small>{{ implode(', ', $opts) }}</small>@endif
                        @include('front.partials.acid-switch', ['item' => $item, 'swap' => '#cartRoot'])
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="ct-qty">
                      <div class="ct-step">
                        <button type="submit" form="q{{ $item['key'] }}m" aria-label="Decrease quantity of {{ $item['name'] }}">&minus;</button>
                        <span aria-live="polite">{{ $item['qty'] }}</span>
                        <button type="submit" form="q{{ $item['key'] }}p" aria-label="Increase quantity of {{ $item['name'] }}">+</button>
                      </div>
                      <button type="submit" form="rm{{ $item['key'] }}" class="ct-del" aria-label="Remove {{ $item['name'] }}">{!! icon('trash', 16) !!}</button>
                    </div>
                  </td>
                  <td class="unit num">{{ bdt($item['price']) }}</td>
                  <td class="num">{{ bdt($item['price'] * $item['qty']) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <a href="{{ route('home') }}" class="link-sf">{!! icon('chevron-left', 15) !!} Continue Shopping</a>
      </div>

      <aside class="ct-sum" aria-label="Order summary">
        <h2>Summary</h2>
        <div class="ct-row"><span>Battery price</span><b>{{ bdt($breakdown['battery']) }}</b></div>
        @if($breakdown['fill'] > 0)<div class="ct-row"><span>Electrolyte cost</span><b>{{ bdt($breakdown['fill']) }}</b></div>@endif
        @if($breakdown['install'] > 0)<div class="ct-row"><span>Technician bill</span><b>{{ bdt($breakdown['install']) }}</b></div>@endif
        @if($breakdown['exchange'] < 0)<div class="ct-row save"><span>(-) Old battery</span><b>-{{ bdt(abs($breakdown['exchange'])) }}</b></div>@endif
        @if($savings > 0)<div class="ct-row save"><span>You Save</span><b>{{ bdt($savings) }}</b></div>@endif
        @if($discount > 0)<div class="ct-row save"><span>Coupon {{ $coupon['code'] }}</span><b>-{{ bdt($discount) }}</b></div>@endif
        <div class="ct-row"><span>Total before transport</span><b>{{ bdt($subtotal - $discount) }}</b></div>
        <div class="ct-row"><span>Transport cost</span><span>{{ bdt((float) setting('delivery_inside', 0)) }} inside Dhaka, {{ bdt((float) setting('delivery_outside', 0)) }} outside</span></div>
        @if($coupon)
          <form action="{{ route('checkout.coupon.remove') }}" method="POST" class="ct-coupon applied" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot" @submit.prevent="send" :aria-busy="busyAttr">
            @csrf
            <span>{{ $coupon['code'] }} applied</span>
            <button type="submit">Remove</button>
          </form>
        @else
          <form action="{{ route('checkout.coupon') }}" method="POST" class="ct-coupon" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot" @submit.prevent="send" :aria-busy="busyAttr">
            @csrf
            <input type="text" name="code" placeholder="Promo Code" aria-label="Promo code" required maxlength="40">
            <button type="submit">Apply</button>
          </form>
        @endif
        <div class="mob-tot"><span>Total</span><b>{{ bdt($subtotal - $discount) }}</b></div>
        <a href="{{ route('checkout') }}" class="btn-sf blue">Confirm Order</a>
      </aside>
    </div>

    @foreach($items as $item)
      <form id="q{{ $item['key'] }}m" action="{{ route('cart.update') }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot" @submit.prevent="send" :aria-busy="busyAttr">@csrf<input type="hidden" name="qty[{{ $item['key'] }}]" value="{{ $item['qty'] - 1 }}"></form>
      <form id="q{{ $item['key'] }}p" action="{{ route('cart.update') }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot" @submit.prevent="send" :aria-busy="busyAttr">@csrf<input type="hidden" name="qty[{{ $item['key'] }}]" value="{{ $item['qty'] + 1 }}"></form>
      <form id="rm{{ $item['key'] }}" action="{{ route('cart.remove', $item['key']) }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot" @submit.prevent="send" :aria-busy="busyAttr">@csrf</form>
    @endforeach
  @endif
  </div>

  @if($suggest->isNotEmpty())
    <section class="sf-sec">
      <div class="st-title">
        <h2>{{ empty($items) ? 'Popular Batteries' : 'You Might Also Need' }}</h2>
        <p>Check &amp; Get Your Desired Battery!</p>
      </div>
      <div class="pgrid">
        @foreach($suggest->take(5) as $product)
          @include('front.partials.product-card', ['product' => $product])
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection
