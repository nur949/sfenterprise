@extends('front.layout')

@section('title', 'Checkout')

@push('pixel')
<script>
fbq('track', 'InitiateCheckout', {
  content_ids: @json(array_map('strval', array_column($items, 'id'))),
  content_type: 'product',
  num_items: {{ array_sum(array_column($items, 'qty')) }},
  value: {{ (float) $subtotal }},
  currency: 'BDT'
});
</script>
@endpush

@php
  $discount = (float) ($coupon['discount'] ?? 0);
  $area = old('delivery_area', 'inside');
  $delivery = $area === 'outside' ? $deliveryOutside : $deliveryInside;
  $itemCount = array_sum(array_column($items, 'qty'));
  $payment = $bankPayment ? old('payment_method', 'cod') : 'cod';
@endphp

@push('head')
<style>
.co{display:grid;grid-template-columns:minmax(0,1fr) 410px;gap:40px;align-items:start}
.co h1{font-size:40px;font-weight:700;color:var(--ink);margin:0 0 22px}
.co-sec{padding:0 0 28px;margin-bottom:28px;border-bottom:1px solid var(--line)}
.co-sec:last-child{border-bottom:0;margin-bottom:0}
.co-sec h2{display:flex;align-items:baseline;gap:12px;font-size:24px;font-weight:700;color:var(--ink);margin:0 0 4px}
.co-sec h2 .n{font-size:16px;color:var(--red)}
.co-sec .hint{color:var(--muted);font-size:14px;margin:0 0 18px}
.co-label{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:6px;display:block}
.co-label em{color:var(--red);font-style:normal}
.co-help{font-size:13px;color:var(--muted);margin-top:6px}
.co textarea.form-control{min-height:auto}
.co ::placeholder{color:#9aa0a8;opacity:1}
.co-opts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.co-opt{position:relative;cursor:pointer;margin:0;display:block}
.co-pay{display:grid;gap:12px}
.co-bank{display:none;border:1px solid var(--line);border-radius:var(--r);padding:14px 16px;background:#fafbfc}
.co-pay:has(input[value=bank]:checked) .co-bank{display:block}
.co-bank-list{display:grid;grid-template-columns:auto minmax(0,1fr);gap:0;margin:0 0 14px;background:#fff;border:1px solid var(--line);border-radius:var(--r);font-size:14.5px}
.co-bank-list dt,.co-bank-list dd{margin:0;padding:9px 12px;border-top:1px solid var(--line)}
.co-bank-list dt{color:var(--muted);font-weight:500}
.co-bank-list dd{color:var(--ink);font-weight:600;overflow-wrap:anywhere}
.co-bank-list dd.num{font-variant-numeric:tabular-nums;letter-spacing:.04em;font-size:15.5px}
.co-bank-list dd.full{grid-column:1/-1}
.co-bank-list dd small{font-weight:400;color:var(--muted);letter-spacing:0;font-size:13px}
.co-bank-list>:first-child,.co-bank-list>:first-child+dd{border-top:0}
.co-opt input{position:absolute;opacity:0;pointer-events:none}
.co-opt .box{display:flex;gap:12px;align-items:flex-start;border:1px solid var(--line-2);border-radius:var(--r-lg);padding:16px;height:100%;transition:border-color .15s,box-shadow .15s}
.co-opt .rad{width:20px;height:20px;border-radius:50%;border:2px solid var(--line-2);flex:0 0 auto;margin-top:1px;position:relative}
.co-opt input:checked+.box{border-color:var(--ink);box-shadow:0 0 0 1px var(--ink)}
.co-opt input:checked+.box .rad{border-color:var(--ink)}
.co-opt input:checked+.box .rad:after{content:"";position:absolute;inset:3px;border-radius:50%;background:var(--ink)}
.co-opt input:focus-visible+.box{outline:2px solid var(--red);outline-offset:2px}
.co-opt b{display:block;font-size:15.5px;color:var(--ink)}
.co-opt small{color:var(--muted);font-size:13.5px}
.co-opt .pr{margin-left:auto;font-weight:700;color:var(--ink);white-space:nowrap}
.co-opt .pr.free{color:var(--ok)}

.co-sum{position:sticky;top:70px;background:var(--soft);border-radius:var(--r-lg);padding:24px}
.co-sum .ttl{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:8px}
.co-sum .ttl h2{font-size:26px;font-weight:700;color:var(--ink);margin:0}
.co-items{max-height:340px;overflow:auto}
.co-it{display:grid;grid-template-columns:60px minmax(0,1fr) auto;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line-2)}
.co-it img{width:60px;height:60px;border-radius:var(--r);object-fit:cover;background:#fff}
.co-it .nm{font-size:14.5px;font-weight:600;line-height:1.3;color:var(--ink)}
.co-it .op{font-size:12.5px;color:var(--muted);line-height:1.35;margin-top:2px}
.co-it .pr{font-weight:700;font-size:15px;text-align:right;white-space:nowrap}
.co-step{display:inline-flex;align-items:center;border:1px solid var(--line-2);border-radius:4px;margin-top:6px;height:30px;overflow:hidden;background:#fff}
.co-step button{width:30px;height:100%;border:0;background:#fff;color:var(--ink);font-size:16px;line-height:1}
.co-step button:hover{background:var(--soft-2)}
.co-step span{min-width:28px;text-align:center;font-size:13.5px;font-weight:600}
.co-sum .coupon{margin:16px 0}
.co-sum .coupon form{display:flex;gap:8px}
.co-sum .coupon input{flex:1;min-width:0;min-height:44px;border:1px solid var(--line-2);border-radius:var(--r);padding:0 12px;font-size:16px;text-transform:uppercase;font-family:var(--font);background:#fff}
.co-sum .coupon .applied{display:flex;justify-content:space-between;align-items:center;gap:8px;background:#fff;border:1px dashed var(--ok);color:var(--ok);border-radius:var(--r);padding:10px 12px;font-size:14px;font-weight:600}
.co-sum .coupon .applied button{background:none;border:0;color:var(--red);font-weight:500;min-height:32px}
.co-rows div{display:flex;justify-content:space-between;gap:12px;font-size:15px;padding:6px 0;color:#41464f}
.co-rows .save{color:var(--ok)}
.co-rows .tot{border-top:1px solid var(--line-2);margin-top:8px;padding-top:16px;color:var(--ink);font-weight:600;align-items:baseline}
.co-rows .tot b{font-size:28px}
.btn-place-order{width:100%;min-height:54px;margin-top:16px;border:0;border-radius:var(--r);background:var(--red);color:#fff;font-weight:700;font-size:17px;display:flex;align-items:center;justify-content:center;gap:.55rem;transition:background .18s;font-family:var(--font)}
.btn-place-order:hover{background:var(--red-2)}
.btn-place-order:disabled{opacity:.7}
.co-place p{font-size:13px;color:var(--muted);text-align:center;margin:10px 0 0}
.co-alert{background:var(--red-soft);border:1px solid #f6c5c7;color:var(--red-2);border-radius:var(--r-lg);padding:12px 16px;margin-bottom:22px;font-size:14.5px;display:flex;gap:10px;align-items:flex-start}
.co-sticky{display:none}
#coSummary:has(form[aria-busy=true]){opacity:.6;transition:opacity .15s}

.phone-modal-backdrop{position:fixed;inset:0;background:rgba(22,24,29,.6);z-index:2000;display:flex;align-items:center;justify-content:center;padding:16px}
.phone-modal{background:#fff;border-radius:var(--r-lg);max-width:400px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,.3);padding:28px 24px;text-align:center}
.phone-modal .pm-icon{width:64px;height:64px;border-radius:50%;background:var(--red-soft);color:var(--red);display:flex;align-items:center;justify-content:center;margin:0 auto 14px}
.phone-modal h3{font-size:26px;font-weight:700;color:var(--ink);margin-bottom:6px}
.phone-modal p{color:var(--muted);font-size:15px;margin-bottom:18px}

@media(max-width:991.98px){
  .co{grid-template-columns:minmax(0,1fr);gap:28px}
  .co-sum{position:static}
}
@media(max-width:575.98px){
  .co h1{font-size:32px}
  .co-opts{grid-template-columns:minmax(0,1fr)}
  .co-sum{padding:20px 16px}
  .co-place{display:none}
  .co-sticky{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:1040;background:#fff;border-top:1px solid var(--line);padding:10px 16px;gap:12px;align-items:center}
  .co-sticky .t{font-size:12px;color:var(--muted);line-height:1.2}
  .co-sticky .t b{display:block;font-size:19px;color:var(--ink)}
  .co-sticky .btn-place-order{min-height:48px;font-size:16px;flex:1;margin:0}
  body{padding-bottom:74px}
  .wa-float{bottom:88px}
}
/* store look: white boxes on the grey page, blue selection and actions */
.co{gap:20px}
.co>*:first-child{background:#fff;border-radius:var(--r);padding:20px}
.co h1{font-size:20px;font-weight:600;line-height:1.3;text-align:center;margin-bottom:16px}
.co-sec h2{font-size:17px}
.co-opt .box{border-width:2px;border-color:var(--line)}
.co-opt input:checked+.box{border-color:var(--second);box-shadow:none}
.co-opt input:checked+.box .rad{border-color:var(--second);background:rgba(44,60,142,.15)}
.co-opt input:checked+.box .rad:after{background:var(--second)}
.co-sum{background:#fff;border-radius:var(--r);padding:20px;top:56px}
.co-sum .ttl h2{font-size:20px}
.co-rows .tot b{font-size:22px;color:var(--accent)}
.btn-place-order{background:var(--second)}
.btn-place-order:hover{background:var(--second-2)}
@media(max-width:575.98px){
  .co>*:first-child{padding:16px 14px}
  .co-sticky{bottom:64px;box-shadow:0 -4px 6px -1px rgba(0,0,0,.1)}
  body{padding-bottom:0}
  main{padding-bottom:76px}
}
</style>
@endpush

@section('content')
<div class="container-xl container" x-data="checkout" data-area="{{ $area }}" data-capture-url="{{ route('checkout.capture') }}" @sf:swapped.window="refresh">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<a href="{{ route('cart') }}">Cart</a>
    {!! icon('chevron-right', 12) !!}<span>Checkout</span>
  </nav>
  @include('front.partials.steps', ['step' => 2])

  <div class="co">
    <form action="{{ route('checkout.place') }}" method="POST" id="checkoutForm" novalidate @submit="place">
      @csrf
      <h1>Your Details</h1>

      @if($errors->any())
        <div class="co-alert" role="alert">{!! icon('x', 18) !!} <span>{{ $errors->first() }}</span></div>
      @endif

      <div class="co-sec">
        <h2><span class="n">01</span> Where should we deliver?</h2>
        <p class="hint">We call this number to confirm the order before dispatch.</p>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="co-label" for="co-name">Full name <em>*</em></label>
            <input type="text" name="name" id="co-name" value="{{ old('name') }}" class="form-control" required autocomplete="name" x-ref="name" @input="capture">
          </div>
          <div class="col-md-6">
            <label class="co-label" for="co-phone">Mobile number <em>*</em></label>
            <input type="tel" name="phone" id="co-phone" value="{{ old('phone') }}" class="form-control" placeholder="01XXXXXXXXX" required inputmode="numeric" autocomplete="tel" x-ref="phone" @input="capture" @blur="phoneBlur">
          </div>
          <div class="col-12">
            <label class="co-label" for="co-address">Full address <em>*</em></label>
            <textarea name="address" id="co-address" rows="3" class="form-control" placeholder="House, road, area, thana and district" required autocomplete="street-address" x-ref="address" @input="capture">{{ old('address') }}</textarea>
          </div>
        </div>
      </div>

      <div class="co-sec">
        <h2><span class="n">02</span> Delivery area</h2>
        <p class="hint">Batteries are heavy, so delivery is charged by area.</p>
        <div class="co-opts">
          @foreach([['inside', 'Inside Dhaka', 'Usually within 24 hours', $deliveryInside], ['outside', 'Outside Dhaka', '48 to 72 hours', $deliveryOutside]] as [$val, $label, $eta, $fee])
            <label class="co-opt">
              <input type="radio" name="delivery_area" value="{{ $val }}" @change="setArea" {{ $area === $val ? 'checked' : '' }}>
              <span class="box">
                <span class="rad"></span>
                <span><b>{{ $label }}</b><small>{{ $eta }}</small></span>
                <span class="pr {{ $fee <= 0 ? 'free' : '' }}">{{ $fee <= 0 ? 'Free' : bdt($fee) }}</span>
              </span>
            </label>
          @endforeach
        </div>
        @if($freeMin > 0 && $subtotal < $freeMin)
          <div class="co-help mt-2">Add {{ bdt($freeMin - $subtotal) }} more for free delivery.</div>
        @endif
      </div>

      <div class="co-sec">
        <h2><span class="n">03</span> Payment</h2>
        <p class="hint">{{ $bankPayment ? 'Pay when the battery arrives, or by bank transfer before delivery.' : 'Pay when the battery arrives.' }}</p>
        <div class="co-pay">
          <label class="co-opt">
            <input type="radio" name="payment_method" value="cod" {{ $payment === 'cod' ? 'checked' : '' }}>
            <span class="box">
              <span class="rad"></span>
              <span><b>Cash on delivery</b><small>Check the battery and its warranty card first, then pay the delivery person.</small></span>
            </span>
          </label>
          @if($bankPayment)
            <label class="co-opt">
              <input type="radio" name="payment_method" value="bank" {{ $payment === 'bank' ? 'checked' : '' }}>
              <span class="box">
                <span class="rad"></span>
                <span><b>Online payment</b><small>Send the final price to our bank account{{ setting('mobile_pay_number') ? ', bKash or Nagad' : '' }} and give us the transaction number.</small></span>
              </span>
            </label>
            <div class="co-bank">
              {{-- "Label: value" lines from the setting become a table; any other line is shown as written. --}}
              <dl class="co-bank-list">
                @foreach(preg_split('/\R/u', trim((string) setting('bank_payment_details'))) as $line)
                  @continue(trim($line) === '')
                  @if(str_contains($line, ':'))
                    @php
                      [$label, $value] = array_map('trim', explode(':', $line, 2));
                    @endphp
                    <dt>{{ $label }}</dt><dd @class(['num' => preg_match('/^[\d\s-]+$/', $value)])>{{ $value }}</dd>
                  @else
                    <dd class="full">{{ trim($line) }}</dd>
                  @endif
                @endforeach
                @if($mobilePay = setting('mobile_pay_number'))
                  <dt>bKash / Nagad</dt><dd class="num">{{ $mobilePay }} <small>(Send Money)</small></dd>
                @endif
              </dl>
              <label for="co-payref" class="co-label">Transaction / reference number <em>*</em></label>
              <input type="text" name="payment_reference" id="co-payref" value="{{ old('payment_reference') }}" class="form-control @error('payment_reference') is-invalid @enderror" maxlength="60" autocomplete="off">
              @error('payment_reference')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
              <div class="co-help">We confirm the order once the payment shows in our account.</div>
            </div>
          @endif
        </div>
      </div>

      <div class="co-sec">
        <h2><span class="n">04</span> Note <small class="text-muted fw-normal" style="font-family:var(--font);font-size:14px">optional</small></h2>
        <p class="hint">For example your IPS model, vehicle or a good time to deliver.</p>
        <label for="co-note" class="visually-hidden">Order note</label>
        <textarea name="note" id="co-note" rows="2" class="form-control" maxlength="500">{{ old('note') }}</textarea>
      </div>
    </form>

    <aside class="co-sum" id="coSummary" aria-label="Order summary" data-subtotal="{{ (float) $subtotal }}" data-discount="{{ $discount }}" data-inside="{{ (float) $deliveryInside }}" data-outside="{{ (float) $deliveryOutside }}">
      <div class="ttl"><h2>Your order</h2><a href="{{ route('cart') }}" class="link-sf">Edit cart</a></div>
      <div class="co-items">
        @foreach($items as $item)
          <div class="co-it">
            <img src="{{ $item['image'] }}" alt="" width="60" height="60">
            <div>
              <div class="nm">{{ $item['name'] }}</div>
              @php $opts = array_values(array_diff($item['options'], ['With acid', 'Without acid', 'With electrolyte', 'Without electrolyte'])); @endphp
              @if($opts)<div class="op">{{ implode(', ', $opts) }}</div>@endif
              @include('front.partials.acid-switch', ['item' => $item, 'swap' => '#coSummary'])
              <div class="co-step">
                <button type="submit" form="qty-{{ $item['key'] }}-minus" aria-label="Decrease quantity of {{ $item['name'] }}">&minus;</button>
                <span>{{ $item['qty'] }}</span>
                <button type="submit" form="qty-{{ $item['key'] }}-plus" aria-label="Increase quantity of {{ $item['name'] }}">+</button>
              </div>
            </div>
            <div class="pr">{{ bdt($item['price'] * $item['qty']) }}</div>
          </div>
        @endforeach
      </div>

      <div class="coupon">
        @if($coupon)
          <div class="applied">
            <span>{!! icon('tag', 14) !!} {{ $coupon['code'] }} applied</span>
            <form action="{{ route('checkout.coupon.remove') }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#coSummary" @submit.prevent="send" :aria-busy="busyAttr">@csrf<button type="submit">Remove</button></form>
          </div>
        @else
          <form action="{{ route('checkout.coupon') }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#coSummary" @submit.prevent="send" :aria-busy="busyAttr">
            @csrf
            <input type="text" name="code" placeholder="Coupon code" aria-label="Coupon code" required>
            <button type="submit" class="btn-sf dark sm" style="min-height:44px">Apply</button>
          </form>
        @endif
      </div>

      <div class="co-rows">
        <div><span>Battery price ({{ $itemCount }} {{ \Illuminate\Support\Str::plural('item', $itemCount) }})</span><span>{{ bdt($breakdown['battery']) }}</span></div>
        @if($breakdown['fill'] > 0)<div><span>Electrolyte cost</span><span>{{ bdt($breakdown['fill']) }}</span></div>@endif
        <div><span>Transport cost</span><span x-text="deliveryText">{{ $delivery <= 0 ? 'Free' : bdt($delivery) }}</span></div>
        @if($breakdown['install'] > 0)<div><span>Technician bill</span><span>{{ bdt($breakdown['install']) }}</span></div>@endif
        @if($breakdown['exchange'] < 0)<div class="save"><span>(-) Old battery</span><span>-{{ bdt(abs($breakdown['exchange'])) }}</span></div>@endif
        @if($discount > 0)<div class="save"><span>Discount ({{ $coupon['code'] }})</span><span>-{{ bdt($discount) }}</span></div>@endif
        <div class="tot"><span>Final price</span><b x-text="totalText">{{ bdt($subtotal + $delivery - $discount) }}</b></div>
      </div>
      <div class="co-place">
        <button class="btn-place-order" type="submit" form="checkoutForm" :disabled="placing">{!! icon('lock', 18) !!}<span x-text="placeLabel"> Place order</span></button>
        <p>{{ $bankPayment ? 'Pay in cash on arrival, or by bank transfer before delivery.' : 'You pay the total in cash when the order arrives.' }}</p>
      </div>
      @foreach($items as $item)
        <form id="qty-{{ $item['key'] }}-minus" action="{{ route('cart.update') }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#coSummary" @submit.prevent="send" :aria-busy="busyAttr">@csrf<input type="hidden" name="qty[{{ $item['key'] }}]" value="{{ $item['qty'] - 1 }}"></form>
        <form id="qty-{{ $item['key'] }}-plus" action="{{ route('cart.update') }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#coSummary" @submit.prevent="send" :aria-busy="busyAttr">@csrf<input type="hidden" name="qty[{{ $item['key'] }}]" value="{{ $item['qty'] + 1 }}"></form>
      @endforeach
    </aside>
  </div>

<div class="co-sticky">
  <div class="t">Total<b x-text="totalText">{{ bdt($subtotal + $delivery - $discount) }}</b></div>
  <button class="btn-place-order" type="submit" form="checkoutForm" :disabled="placing">{!! icon('lock', 16) !!}<span x-text="placeLabel"> Place order</span></button>
</div>

<div class="phone-modal-backdrop" x-show="modal" x-cloak @click="backdrop" @keydown.escape.window="closeModal" role="dialog" aria-modal="true" aria-labelledby="pmTitle">
  <div class="phone-modal">
    <div class="pm-icon">{!! icon('phone-call', 30) !!}</div>
    <h3 id="pmTitle">Check your mobile number</h3>
    <p>Enter an 11 digit mobile number starting with 01 (01XXXXXXXXX) so we can confirm your order.</p>
    <button type="button" class="btn-sf dark" x-ref="modalOk" @click="closeModal">OK</button>
  </div>
</div>
</div>
@endsection
