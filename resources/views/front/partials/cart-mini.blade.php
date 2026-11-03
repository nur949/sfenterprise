{{-- Cart drawer body. Lives in the layout, so every server-rendered page (and every AJAX swap) carries a fresh copy. --}}
@php
  $miniItems = \App\Services\Cart::items();
  $miniSubtotal = \App\Services\Cart::subtotal();
  $miniCoupon = $miniItems ? \App\Http\Controllers\CheckoutController::currentCoupon() : null;
  $miniDiscount = $miniCoupon['discount'] ?? 0;
@endphp
<div id="cartMini">
  <ul class="cm-items {{ $miniItems ? '' : 'empty' }}">
    @forelse($miniItems as $line)
      <li>
        <img src="{{ $line['image'] }}" alt="" width="40" height="40" loading="lazy">
        <div class="tx">
          <a href="{{ route('product', $line['slug']) }}">{{ $line['name'] }}</a>
          @if($line['options'])<small>{{ implode(', ', $line['options']) }}</small>@endif
          <p>{{ bdt($line['price']) }} &times; {{ $line['qty'] }} = {{ bdt($line['price'] * $line['qty']) }}</p>
        </div>
        <form action="{{ route('cart.remove', $line['key']) }}" method="POST" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot,#coSummary" @submit.prevent="send" :aria-busy="busyAttr">
          @csrf
          <button type="submit" aria-label="Remove {{ $line['name'] }}">{!! icon('trash', 15) !!}</button>
        </form>
      </li>
    @empty
      <li class="none">Empty Cart</li>
    @endforelse
  </ul>
  <footer class="cm-foot">
    @if($miniCoupon)
      <form action="{{ route('checkout.coupon.remove') }}" method="POST" class="cm-promo applied" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot,#coSummary" @submit.prevent="send" :aria-busy="busyAttr">
        @csrf
        <span>{{ $miniCoupon['code'] }} applied</span>
        <button type="submit">Remove</button>
      </form>
    @elseif($miniItems)
      <form action="{{ route('checkout.coupon') }}" method="POST" class="cm-promo" x-data="ajaxForm" data-ajax="swap" data-swap="#cartRoot,#coSummary" @submit.prevent="send" :aria-busy="busyAttr">
        @csrf
        <input type="text" name="code" placeholder="Promo Code" aria-label="Promo code" required maxlength="40">
        <button type="submit">Apply</button>
      </form>
    @endif
    <div class="cm-row"><span>Sub Total</span><b>{{ bdt($miniSubtotal) }}</b></div>
    @if($miniDiscount > 0)<div class="cm-row save"><span>Discount</span><b>-{{ bdt($miniDiscount) }}</b></div>@endif
    <div class="cm-row tot"><span>Total</span><b>{{ bdt(max(0, $miniSubtotal - $miniDiscount)) }}</b></div>
    @if($miniItems)
      <a href="{{ route('cart') }}" class="cm-checkout">Checkout</a>
    @else
      <span class="cm-checkout off" aria-disabled="true">Checkout</span>
    @endif
  </footer>
</div>
