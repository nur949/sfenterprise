@php
  // Store card: photo on top, name, short spec line, price, then Buy Now (straight to checkout) and add to cart.
  $wished = in_array($product->id, wishlist_ids(), true);
  $url = route('product', $product->slug);
  $off = $product->discount_percent;
  $specs = $product->spec_chips;
  // On the Dealer Price page the dealer (invoice) price leads; dealers order by phone at that price.
  $dealerView = ($collection ?? null) === 'wholesale' && $product->dealer_price;
@endphp
<article class="pc">
  <a href="{{ $url }}" class="pc-media" tabindex="-1" aria-hidden="true">
    <img src="{{ $product->image_url }}" alt="" loading="lazy" width="1100" height="825">
  </a>
  @if($product->badge)
    <span class="pc-badge">{{ $product->badge }}</span>
  @elseif($off > 0 && ! prices_hidden())
    <span class="pc-badge off">Save {{ bdt($product->regular_price - $product->price) }}</span>
  @endif
  <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="pc-wish" x-data="ajaxForm" data-ajax="json" data-pressed="{{ $wished ? 1 : 0 }}" @submit.prevent="send" @sf:wish.window="onWish" :aria-busy="busyAttr">
    @csrf
    <button type="submit" class="wish-btn" :aria-pressed="pressedAttr" aria-pressed="{{ $wished ? 'true' : 'false' }}" aria-label="Save {{ $product->name }}">{!! icon('heart', 17) !!}</button>
  </form>
  <div class="pc-body">
    <h3 class="pc-name"><a href="{{ $url }}">{{ $product->name }}</a></h3>
    @if($specs)
      <p class="pc-spec">{{ implode(', ', $specs) }}</p>
    @elseif($product->short_description)
      <p class="pc-spec">{{ \Illuminate\Support\Str::limit(strip_tags($product->short_description), 140) }}</p>
    @endif
    @if(prices_hidden())
      {{-- Admin has prices switched off: no price, no cart; the buyer is pointed to a nearby dealer. --}}
      @if(dealers_enabled())
        <p class="pc-ask" lang="bn">দাম জানতে নিকটস্থ ডিলারের সাথে যোগাযোগ করুন</p>
        <div class="pc-buy">
          <a href="{{ route('dealers') }}" class="pc-order pc-call">{!! icon('map-pin', 16) !!} <span lang="bn">নিকটস্থ ডিলার</span></a>
        </div>
      @else
        @php $askLine = trim(explode(',', (string) setting('hotline'))[0] ?? ''); @endphp
        <p class="pc-ask" lang="bn">দাম জানতে আমাদের হটলাইনে ফোন করুন</p>
        @if($askLine)
          <div class="pc-buy">
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $askLine) }}" class="pc-order pc-call">{!! icon('phone-call', 16) !!} Call {{ $askLine }}</a>
          </div>
        @endif
      @endif
    @elseif($dealerView)
      <div class="pc-price">
        <span class="now">{{ bdt($product->dealer_price) }}</span>
        <span class="pc-retail">Dealer price. Retail {{ bdt($product->price) }}</span>
      </div>
      @php $dealerLine = trim(explode(',', (string) setting('hotline'))[0] ?? ''); @endphp
      <div class="pc-buy">
        <a href="{{ $dealerLine ? 'tel:'.preg_replace('/[^\d+]/', '', $dealerLine) : (dealers_enabled() ? route('dealership.apply') : route('track')) }}" class="pc-order pc-call">{!! icon('phone-call', 16) !!} Call to order</a>
      </div>
    @else
      <div class="pc-price">
        <span class="now">{{ bdt($product->price) }}</span>
        @if($off > 0)<span class="was">{{ bdt($product->regular_price) }}</span>@endif
      </div>
      <form action="{{ route('cart.add', $product) }}" method="POST" class="pc-buy" x-data="ajaxForm" data-ajax="json" @submit.prevent="send" :aria-busy="busyAttr">
        @csrf
        <button type="submit" name="buy_now" value="1" class="pc-order" @disabled($product->stock < 1)>{{ $product->stock < 1 ? 'Out of Stock' : 'Buy Now' }}</button>
        <button type="submit" class="pc-cart" @disabled($product->stock < 1) aria-label="Add {{ $product->name }} to cart">{!! icon('cart', 18) !!}</button>
      </form>
    @endif
  </div>
</article>
