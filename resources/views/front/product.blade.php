@extends('front.layout')

@section('title', $product->name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($product->short_description ?: $product->name)), 155))

@push('pixel')
<script>
fbq('track', 'ViewContent', {
  content_ids: ['{{ $product->id }}'],
  content_name: @json($product->name),
  content_type: 'product',
  content_category: @json($product->category->name ?? ''),
  @unless(prices_hidden())value: {{ (float) $product->price }},
  currency: 'BDT'@endunless
});
</script>
@endpush

@php
  $gallery = $product->galleryUrls();
  // Carousel slides: photos, with the product video as the second slide.
  $slides = array_map(fn ($u) => ['type' => 'image', 'src' => $u, 'thumb' => $u], $gallery);
  if ($video = $product->video) {
      array_splice($slides, 1, 0, [$video]);
  }
  $cat = $product->category;
  $parent = $cat?->parent;
  $avg = round((float) $reviews->avg('rating'), 1);
  $count = $reviews->count();
  $dist = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($s) => [$s => $reviews->where('rating', $s)->count()]);
  $wished = in_array($product->id, wishlist_ids(), true);
  $star = '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/>';
  $inStock = $product->stock > 0;
  $rows = $product->specRows();
  if (! $rows) {
      // Older products: "12V 200Ah | Tubular IPS | 24 months warranty" in the subtitle becomes labelled rows.
      $rows = collect(explode('|', (string) $product->subtitle))->map(fn ($v) => trim($v))->filter()->values()
          ->mapWithKeys(fn ($v, $i) => [match (true) {
              (bool) preg_match('/warranty/i', $v) => 'Warranty',
              (bool) preg_match('/plate/i', $v) => 'Plates',
              $i === 0 => 'Rating',
              default => 'Type',
          } => $v])->all();
  }
  // Key features: the short list buyers check first.
  $features = array_filter([
      'Model' => $product->name,
      'Rating' => trim(($product->voltage ? $product->voltage.'V ' : '').($product->capacity_ah ? $product->capacity_ah.'Ah' : '')) ?: ($rows['Rating'] ?? null),
      'Technology' => $product->technology ?: ($rows['Type'] ?? null),
      'Plates' => $product->plates ? $product->plates.' plates' : null,
      'Warranty' => $product->warranty_months ? $product->warranty_months.' months' : ($rows['Warranty'] ?? null),
      'Fits' => $product->recommended_for,
  ]);
  $variants = $product->seriesVariants();
  $services = $product->serviceOptions();
  $hotlines = array_values(array_filter(array_map('trim', explode(',', (string) setting('hotline')))));
  $pricesOff = prices_hidden();
  $questions = [
      ['How long will it run my IPS?', 'It depends on the load. A '.($product->capacity_ah ?: 150).'Ah battery on a 1000VA IPS running fans and lights usually gives 3 to 5 hours. Call us with your load and we will work it out.'],
      ['Does it come with electrolyte?', isset($services['fill']) ? 'You choose. Without electrolyte it ships dry; with electrolyte'.($pricesOff ? '' : ' (+'.bdt($services['fill'][2]).')').' we fill and charge it before delivery, ready to use.' : 'This battery needs no acid filling.'],
      ['How do I claim warranty?', 'Keep your invoice. Bring the battery to our office or call the hotline, and we test it and act as the warranty card states.'],
  ];
@endphp

@push('head')
<style>
.pd-wrap{padding-top:4px}
.pd{display:grid;grid-template-columns:minmax(0,3fr) minmax(0,4fr);gap:20px;background:#fff;border-radius:var(--r);padding:20px;box-shadow:0 1px 2px rgba(16,24,40,.06)}

/* gallery */
.pd-gallery{min-width:0}
.pd-stage{position:relative}
.pd-track{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;outline:none}
.pd-track::-webkit-scrollbar{display:none}
.pd-track:focus-visible{box-shadow:inset 0 0 0 2px var(--second)}
.pd-slide{flex:0 0 100%;scroll-snap-align:start;aspect-ratio:4/3;position:relative;overflow:hidden;border-radius:var(--r);background:#fff}
.pd-slide img{width:100%;height:100%;object-fit:contain;display:block}
.pd-slide.is-video{background:var(--main)}
.pd-video{position:absolute;inset:0}
.pd-video img{opacity:.7;padding:0;object-fit:cover}
.pd-video iframe,.pd-slide video{position:absolute;inset:0;width:100%;height:100%;border:0;background:#000}
.pd-play{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:68px;height:68px;border-radius:50%;border:0;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;padding-left:4px}
.pd-vlabel{position:absolute;left:50%;top:calc(50% + 50px);transform:translateX(-50%);color:#fff;font-size:13px;font-weight:600;white-space:nowrap}
.pd-video.playing img,.pd-video.playing .pd-play,.pd-video.playing .pd-vlabel{display:none}
.pd-stage .pd-wish{position:absolute;top:8px;right:8px;z-index:4;margin:0}
.pd-stage .pc-badge{top:10px;left:10px}
.pd-full{position:absolute;bottom:8px;right:8px;z-index:4;width:36px;height:36px;border-radius:50%;border:1px solid var(--line);background:#fff;color:var(--text);display:flex;align-items:center;justify-content:center}
.pd-stage:fullscreen{background:#fff;display:flex;align-items:center}
.pd-stage:fullscreen .pd-track{width:100%}
.pd-stage:fullscreen .pd-slide{aspect-ratio:auto;height:100vh}
.pd-thumbs{display:flex;justify-content:safe center;gap:8px;margin-top:10px;overflow-x:auto;scrollbar-width:thin;padding:2px 2px 6px;scroll-behavior:smooth}
.pd-thumbs .pd-thumb{flex:0 0 auto}
.pd-nav{position:absolute;top:50%;z-index:4;width:40px;height:40px;margin-top:-20px;border-radius:50%;border:1px solid var(--line);background:rgba(255,255,255,.92);color:var(--text);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(16,24,40,.15);transition:background .15s,color .15s}
.pd-nav:hover{background:var(--second);border-color:var(--second);color:#fff}
.pd-nav.prev{left:8px}.pd-nav.next{right:8px}
.pd-count{position:absolute;left:8px;bottom:8px;z-index:4;padding:3px 9px;border-radius:4px;background:rgba(8,22,33,.75);color:#fff;font-size:12.5px}
.pd-thumb{position:relative;width:60px;height:45px;border:1px solid var(--line);border-radius:var(--r);overflow:hidden;background:#fff;padding:2px;opacity:.6;transition:opacity .15s,border-color .15s}
.pd-thumb:hover{opacity:1}
.pd-thumb img{width:100%;height:100%;object-fit:cover}
.pd-thumb .vb{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(8,22,33,.5);color:#fff}
.pd-thumb.on{opacity:1;border-color:var(--second)}

/* info */
.pd h1{font-size:20px;font-weight:600;line-height:1.35;color:var(--second);margin:0 0 8px}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.chip{display:inline-flex;align-items:center;gap:4px;min-height:32px;padding:0 14px;border-radius:999px;background:var(--page);font-size:14px;color:#374151}
.chip b{font-weight:600;color:var(--text)}
.chip.in b{color:var(--ok)}
.chip.out b{color:#dc2626}
.pd h2.kf,.pd .opt-h{font-size:16px;font-weight:600;color:var(--text);margin:0 0 6px}
.kf-list{list-style:none;padding:0;margin:0 0 4px;font-size:14.5px;line-height:1.75;color:#374151}
.kf-more{display:inline-block;color:var(--accent);text-decoration:underline;font-size:14.5px;margin-bottom:16px;background:none;border:0;padding:0}
.kf-more:hover{color:var(--accent-2)}
.pd-stars{display:inline-flex;align-items:center;gap:1px;color:var(--star)}

/* capacity variants */
.pd-variants{margin-bottom:16px}
.pd-variants .opts{display:flex;flex-wrap:wrap;gap:8px}
.pd-variants a{display:flex;flex-direction:column;min-width:92px;padding:8px 12px;border:2px solid var(--line);border-radius:var(--r-lg);line-height:1.25;transition:border-color .15s}
.pd-variants a:hover{border-color:var(--second)}
.pd-variants a b{font-size:16px;font-weight:600;color:var(--text)}
.pd-variants a small{font-size:12.5px;color:var(--muted)}
.pd-variants a small.sub{font-size:13px;font-weight:600;color:#374151}
.pd-variants a.on{border-color:var(--second)}

/* option cards (electrolyte, services) in the payment card style */
.opt-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:8px 0 16px;border:0;padding:0}
.opt-grid legend{float:none;width:auto;padding:0}
.oc{position:relative;display:block;margin:0;cursor:pointer}
.oc input{position:absolute;opacity:0;pointer-events:none}
.oc .box{display:flex;align-items:center;gap:10px;height:100%;padding:12px;border:2px solid var(--line);border-radius:var(--r-lg);background:#fff;transition:border-color .15s}
.oc .dot{flex:0 0 auto;width:20px;height:20px;border-radius:50%;border:1.5px solid var(--line-2);display:flex;align-items:center;justify-content:center}
.oc .dot:after{content:"";width:10px;height:10px;border-radius:50%;background:transparent}
.oc.sq .dot{border-radius:4px}
.oc.sq .dot:after{width:10px;height:6px;border-radius:0;border:solid transparent;border-width:0 0 2px 2px;transform:rotate(-45deg) translate(1px,-1px);background:none}
.oc .tx{min-width:0}
.oc h4{font-size:18px;font-weight:600;color:var(--text);margin:0;line-height:1.2}
.oc h4.minus{color:var(--ok)}
.oc p{margin:0;font-size:13px;color:#4b5563;line-height:1.4}
.oc input:checked+.box{border-color:var(--second)}
.oc input:checked+.box .dot{border-color:var(--second);background:rgba(55,73,187,.15)}
.oc input:checked+.box .dot:after{background:var(--second)}
.oc.sq input:checked+.box .dot:after{background:none;border-color:var(--second)}
.oc input:focus-visible+.box{outline:2px solid var(--accent);outline-offset:2px}
.pd-total{display:flex;justify-content:space-between;align-items:baseline;gap:12px;background:var(--page);border-radius:var(--r);padding:10px 14px;margin-bottom:12px;font-size:14px;color:#374151}
.pd-total b{font-size:18px;color:var(--accent)}
#pdMain[aria-busy=true]{opacity:.6;transition:opacity .15s}

/* quantity + buy */
.pd-buy{display:flex;gap:12px;flex-wrap:wrap}
.pd-ship{display:flex;gap:8px;align-items:flex-start;margin:12px 0 0;font-size:13.5px;color:var(--muted)}
.pd-usage-link{display:inline-flex;align-items:center;gap:6px;flex-wrap:wrap;min-height:44px;margin-top:10px;padding:0;border:0;background:none;color:var(--second);font-weight:600;font-size:15px;text-align:left}
.pd-usage-link small{font-weight:400;color:var(--muted);font-size:13px}
.pd-usage-link:hover span{text-decoration:underline}
.pd-ship svg{flex:none;margin-top:2px}
.qty{display:flex;align-items:center}
.qty button{width:48px;height:48px;border:1px solid var(--line);background:#fff;color:var(--text);display:flex;align-items:center;justify-content:center;font-size:18px;border-radius:var(--r)}
.qty button:hover{background:var(--page)}
.qty input{width:48px;height:48px;border:1px solid var(--line);border-left:0;border-right:0;text-align:center;font-weight:600;font-size:16px;font-family:var(--font);-moz-appearance:textfield;border-radius:0}
.qty input::-webkit-inner-spin-button,.qty input::-webkit-outer-spin-button{-webkit-appearance:none;margin:0}
.qty button:first-child{border-radius:var(--r) 0 0 var(--r)}
.qty button:last-child{border-radius:0 var(--r) var(--r) 0}
.pd-buy .btn-sf{flex:1;min-width:130px;min-height:48px}

/* tabs (lifted) */
.lt{margin-top:20px}
.lt-nav{display:flex;overflow-x:auto;scrollbar-width:none}
.lt-nav::-webkit-scrollbar{display:none}
.lt-nav button{flex:0 0 auto;min-height:44px;padding:0 18px;border:1px solid transparent;border-bottom:0;border-radius:var(--r) var(--r) 0 0;background:none;font-family:var(--font);font-size:15px;color:#4b5563;white-space:nowrap}
.lt-nav button:hover{color:var(--text)}
.lt-nav button[aria-selected=true]{background:#fff;border-color:var(--line);color:var(--text);font-weight:600;position:relative;z-index:1;margin-bottom:-1px}
.lt-pane{background:#fff;border:1px solid var(--line);border-radius:0 var(--r) var(--r) var(--r);padding:24px}
.lt-pane h2{font-size:20px;font-weight:600;color:var(--second);margin:0 0 10px}
.sp-table{width:100%;font-size:14.5px;border-collapse:separate;border-spacing:0}
.sp-table thead th{background:var(--second-soft);color:var(--second);font-weight:600;padding:10px 16px;text-align:left}
.sp-table thead th:first-child{border-radius:var(--r) 0 0 var(--r)}
.sp-table thead th:last-child{border-radius:0 var(--r) var(--r) 0}
.sp-table tbody td{padding:11px 16px;border-bottom:1px solid var(--line);vertical-align:top}
.sp-table tbody td:first-child{width:32%;color:#6b7280}
.sp-table tbody tr:hover td{background:var(--page)}
.faq-q{border-bottom:1px solid var(--line);padding:14px 0}
.faq-q b{display:block;font-size:15px;margin-bottom:4px}
.faq-q p{margin:0;color:#4b5563;font-size:14.5px}
.pd-rsum{display:flex;gap:32px;align-items:center;padding-bottom:20px;border-bottom:1px solid var(--line);margin-bottom:8px;flex-wrap:wrap}
.pd-rsum .big{font-size:48px;font-weight:700;color:var(--text);line-height:1}
.pd-rsum .stars{color:var(--star);display:flex;gap:2px;margin:6px 0 4px}
.pd-bars{flex:1;min-width:220px;max-width:420px}
.pd-bars div{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--muted);margin-bottom:6px}
.pd-bars .bar{flex:1;height:6px;border-radius:3px;background:var(--page);overflow:hidden}
.pd-bars .bar i{display:block;height:100%;background:var(--second)}
.pd-review{display:flex;gap:14px;padding:16px 0;border-bottom:1px solid var(--line)}
.pd-review .av{width:40px;height:40px;border-radius:50%;background:var(--second-soft);color:var(--second);display:flex;align-items:center;justify-content:center;font-weight:600;flex:0 0 auto}
.pd-review .stars{color:var(--star);display:inline-flex;gap:1px}
.pd-review p{margin:6px 0 0;color:#374151}
.pd-form{border:1px solid var(--line);border-radius:var(--r-lg);padding:20px;margin-top:22px;max-width:760px}
.pd-form h3{font-size:18px;font-weight:600;margin-bottom:14px}
.pd-rate{display:inline-flex;flex-direction:row-reverse;gap:2px}
.pd-rate input{position:absolute;opacity:0;width:1px;height:1px}
.pd-rate label{color:var(--line-2);cursor:pointer;padding:2px}
.pd-rate input:checked~label,.pd-rate label:hover,.pd-rate label:hover~label{color:var(--star)}
.pd-rate input:focus-visible+label{outline:2px solid var(--accent);border-radius:4px}

@media(max-width:767.98px){
  .pd{grid-template-columns:minmax(0,1fr)}
  .lt-pane{padding:18px 14px}
  .lt-nav button{padding:0 12px;font-size:14px}
}
@media(max-width:479.98px){
  .opt-grid{grid-template-columns:minmax(0,1fr)}
  .pd{padding:14px}
}
</style>
@endpush

@section('content')
<div x-data="variantNav">
<div class="container-xl container pd-wrap" id="pdMain" x-data="tabs" :aria-busy="busyAttr">

  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    @if($parent){!! icon('chevron-right', 12) !!}<a href="{{ route('category', $parent->slug) }}">{{ $parent->name }}</a>@endif
    @if($cat){!! icon('chevron-right', 12) !!}<a href="{{ route('category', $cat->slug) }}">{{ $cat->name }}</a>@endif
    {!! icon('chevron-right', 12) !!}<span>{{ $product->name }}</span>
  </nav>

  <div class="pd">
    {{-- Gallery: photo (and video) slides, small thumbnails underneath --}}
    <div class="pd-gallery" x-data="gallery">
      <div class="pd-stage" x-ref="stage">
        @if($product->badge)
          <span class="pc-badge">{{ $product->badge }}</span>
        @elseif($product->discount_percent > 0 && ! $pricesOff)
          <span class="pc-badge off">Save {{ bdt($product->regular_price - $product->price) }}</span>
        @endif
        <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="pd-wish" x-data="ajaxForm" data-ajax="json" data-pressed="{{ $wished ? 1 : 0 }}" @submit.prevent="send" @sf:wish.window="onWish" :aria-busy="busyAttr">
          @csrf
          <button type="submit" class="wish-btn" :aria-pressed="pressedAttr" aria-pressed="{{ $wished ? 'true' : 'false' }}" aria-label="Save this battery">{!! icon('heart', 18) !!}</button>
        </form>

        <div class="pd-track" x-ref="track" @scroll.passive="onScroll" @keydown="onKey" tabindex="0" aria-label="Product photos. Use the arrow keys to browse.">
          @foreach($slides as $i => $s)
            <div class="pd-slide {{ $s['type'] === 'image' ? 'is-img' : 'is-video' }}" aria-label="{{ $i + 1 }} of {{ count($slides) }}">
              @if($s['type'] === 'image')
                <img src="{{ $s['src'] }}" alt="{{ $product->name }} photo {{ $i + 1 }}" width="600" height="600" @if($i) loading="lazy" @endif>
              @elseif($s['type'] === 'file')
                <video src="{{ $s['src'] }}" poster="{{ $s['thumb'] }}" controls preload="metadata" playsinline></video>
              @else
                <div class="pd-video" data-embed="{{ $s['src'] }}">
                  <img src="{{ $s['thumb'] }}" alt="{{ $product->name }} video" loading="lazy">
                  <button type="button" class="pd-play" @click="play" aria-label="Play video">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14z"/></svg>
                  </button>
                  <span class="pd-vlabel">Product video</span>
                </div>
              @endif
            </div>
          @endforeach
        </div>
        @if(count($slides) > 1)
          <button type="button" class="pd-nav prev" @click="prev" aria-label="Previous photo">{!! icon('chevron-left', 20) !!}</button>
          <button type="button" class="pd-nav next" @click="next" aria-label="Next photo">{!! icon('chevron-right', 20) !!}</button>
          <span class="pd-count" x-text="countLabel" aria-live="polite">1 / {{ count($slides) }}</span>
        @endif
        <button type="button" class="pd-full" @click="full" aria-label="View full screen">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
        </button>
      </div>

      @if(count($slides) > 1)
        <div class="pd-thumbs">
          @foreach($slides as $i => $s)
            <button type="button" class="pd-thumb {{ $i === 0 ? 'on' : '' }}" data-i="{{ $i }}" @click="pick" aria-label="Show {{ $s['type'] === 'image' ? 'photo' : 'video' }} {{ $i + 1 }}">
              <img src="{{ $s['thumb'] }}" alt="" loading="lazy">
              @if($s['type'] !== 'image')
                <span class="vb"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14z"/></svg></span>
              @endif
            </button>
          @endforeach
        </div>
      @endif
    </div>

    {{-- Info --}}
    <div>
      <h1>{{ $product->name }}</h1>

      <div class="chips">
        @unless($pricesOff)<span class="chip">Price: <b>{{ bdt($product->price) }}</b></span>@endunless
        @if($product->discount_percent > 0 && ! $pricesOff)<span class="chip">Regular Price: <b><s>{{ bdt($product->regular_price) }}</s></b></span>@endif
        <span class="chip {{ $inStock ? 'in' : 'out' }}">Status: <b>{{ $inStock ? 'In Stock' : 'Out of Stock' }}</b></span>
        @if($product->sku)<span class="chip">Product Code: <b>{{ $product->sku }}</b></span>@endif
        @if($product->brand)<span class="chip">Brand: <b>{{ $product->brand }}</b></span>@endif
        @if($count)
          <a href="#pdTabs" class="chip" @click.prevent="showReviews">
            <span class="pd-stars">@for($s = 1; $s <= 5; $s++)<svg width="13" height="13" viewBox="0 0 24 24" fill="{{ $s <= round($avg) ? 'currentColor' : '#dcdde0' }}" aria-hidden="true">{!! $star !!}</svg>@endfor</span>
            <b>{{ number_format($avg, 1) }}</b> ({{ $count }})
          </a>
        @endif
      </div>

      @if($features)
        <h2 class="kf">Key Features</h2>
        <ul class="kf-list">
          @foreach($features as $label => $value)
            <li>{{ $label }}: {{ $value }}</li>
          @endforeach
        </ul>
        <button type="button" class="kf-more" @click="showSpec">View More Info</button>
      @endif

      @if($variants->count() > 1)
        <div class="pd-variants">
          <div class="opt-h">{{ str_ends_with($product->variantLabel()[0], ' Plate') ? 'Plate & Capacity' : 'Capacity' }}</div>
          <div class="opts">
            @foreach($variants as $v)
              @php
                $on = $v->id === $product->id;
                [$label, $sub] = $v->variantLabel();
              @endphp
              <a href="{{ route('product', $v->slug) }}" @click="go" class="{{ $on ? 'on' : '' }}" @if($on) aria-current="true" @endif>
                <b>{{ $label }}</b>
                @if($sub)<small class="sub">{{ $sub }}</small>@endif
                <small>{{ $v->stock < 1 ? 'Sold out' : ($pricesOff ? 'In stock' : bdt($v->price)) }}</small>
              </a>
            @endforeach
          </div>
        </div>
      @endif

      @if($pricesOff)
        @include('front.partials.price-off')
      @else
      {{-- Add to cart goes over AJAX and opens the cart drawer; Buy Now goes to checkout. --}}
      <form action="{{ route('cart.add', $product) }}" method="POST" id="pdBuy" x-data="ajaxForm" data-ajax="json" @submit.prevent="send" :aria-busy="busyAttr">
        @csrf
        <div x-data="buyBox" data-base="{{ (float) $product->price }}" data-max="{{ max(1, $product->stock) }}">
          @if(isset($services['fill']))
            {{-- Every battery with an electrolyte price: the buyer picks whether it arrives filled and charged. --}}
            <fieldset class="opt-grid">
              <legend class="opt-h">Electrolyte</legend>
              <label class="oc">
                <input type="radio" name="acid" value="without" data-amount="0" checked @change="recalc">
                <span class="box"><span class="dot"></span><span class="tx"><h4>{{ bdt($product->price) }}</h4><p>Without electrolyte</p><p>Ships dry, fill before first use</p></span></span>
              </label>
              <label class="oc">
                <input type="radio" name="acid" value="with" data-amount="{{ $services['fill'][2] }}" @change="recalc">
                <span class="box"><span class="dot"></span><span class="tx"><h4>{{ bdt($product->price + $services['fill'][2]) }}</h4><p>With electrolyte (+{{ bdt($services['fill'][2]) }})</p><p>Filled and charged, ready to use</p></span></span>
              </label>
            </fieldset>
          @endif
          @php $extras = array_diff_key($services, ['fill' => true]); @endphp
          @if($extras)
            <fieldset class="opt-grid">
              <legend class="opt-h">Add Services</legend>
              @foreach($extras as $key => [$label, $note, $amount])
                <label class="oc sq">
                  <input type="checkbox" name="options[]" value="{{ $key }}" data-amount="{{ $amount }}" @change="recalc">
                  <span class="box"><span class="dot"></span><span class="tx"><h4 class="{{ $amount < 0 ? 'minus' : '' }}">{{ $amount < 0 ? '-' : '+' }}{{ bdt(abs($amount)) }}</h4><p>{{ $label }}</p><p>{{ $note }}</p></span></span>
                </label>
              @endforeach
            </fieldset>
          @endif
          <div class="pd-total" x-show="showTotal" x-cloak aria-live="polite">
            <span x-text="unitLine"></span>
            <b x-text="totalText"></b>
          </div>
          <div class="pd-buy">
            <div class="qty">
              <button type="button" @click="dec" aria-label="Decrease quantity">&minus;</button>
              <input type="number" name="qty" :value="qty" @input="setQty" @change="clamp" value="1" min="1" max="{{ max(1, $product->stock) }}" aria-label="Quantity">
              <button type="button" @click="inc" aria-label="Increase quantity">+</button>
            </div>
            <button class="btn-sf soft" type="submit" @disabled(! $inStock)>{!! icon('cart', 18) !!} Add to Cart</button>
            <button class="btn-sf blue" type="submit" name="buy_now" value="1" @disabled(! $inStock)>Buy Now</button>
          </div>
          {{-- Transport is charged by area, which the buyer picks at checkout; say so here so the price is not a surprise. --}}
          <p class="pd-ship">{!! icon('truck', 16) !!} <span>Transport cost: {{ bdt((float) setting('delivery_inside', 0)) }} inside Dhaka, {{ bdt((float) setting('delivery_outside', 0)) }} outside Dhaka. You pick the area at checkout.</span></p>
        </div>
      </form>
      @endif
      @if($product->usage_guide)
        <button type="button" class="pd-usage-link" @click="showUsage">{!! icon('list', 16) !!} <span lang="bn">ব্যবহারবিধি দেখুন</span> <small>(প্রথমবার চার্জ ও প্রতিদিনের যত্ন)</small></button>
      @endif
    </div>
  </div>

  {{-- Tabs: Specification / Description / Questions / Reviews --}}
  <div class="lt" id="pdTabs" x-ref="tabs">
    <div class="lt-nav" role="tablist" @keydown="onKey">
      <button type="button" role="tab" id="tab-spec" data-tab="spec" @click="select" :aria-selected="specSel" aria-selected="true" aria-controls="pd-spec">Specification</button>
      <button type="button" role="tab" id="tab-desc" data-tab="desc" @click="select" :aria-selected="descSel" aria-selected="false" aria-controls="pd-desc">Description</button>
      @if($product->usage_guide)
        <button type="button" role="tab" id="tab-use" data-tab="use" @click="select" :aria-selected="useSel" aria-selected="false" aria-controls="pd-use" lang="bn">ব্যবহারবিধি</button>
      @endif
      <button type="button" role="tab" id="tab-faq" data-tab="faq" @click="select" :aria-selected="faqSel" aria-selected="false" aria-controls="pd-faq">Questions ({{ count($questions) }})</button>
      <button type="button" role="tab" id="tab-rev" data-tab="rev" @click="select" :aria-selected="revSel" aria-selected="false" aria-controls="pd-rev">Reviews ({{ $count }})</button>
    </div>

    <div class="lt-pane" id="pd-spec" role="tabpanel" aria-labelledby="tab-spec" x-show="isSpec">
      <div class="table-responsive">
        <table class="sp-table">
          <thead><tr><th>Specification</th><th></th></tr></thead>
          <tbody>
            @foreach($rows as $label => $value)
              <tr><td>{{ $label }}</td><td>{{ $value }}</td></tr>
            @endforeach
            @if($product->sku)<tr><td>Product Code</td><td>{{ $product->sku }}</td></tr>@endif
            @if($cat)<tr><td>Category</td><td>{{ $parent ? $parent->name.' / ' : '' }}{{ $cat->name }}</td></tr>@endif
            <tr><td>Availability</td><td>{{ $inStock ? 'In stock' : 'Out of stock' }}</td></tr>
            @unless($pricesOff)
            <tr><td>Payment</td><td>Cash on delivery, bKash, Nagad{{ \App\Http\Controllers\CheckoutController::bankPaymentEnabled() ? ', online bank transfer' : '' }}</td></tr>
            <tr><td>Delivery</td><td>Inside Dhaka {{ bdt(setting('delivery_inside', 150)) }}, outside Dhaka {{ bdt(setting('delivery_outside', 300)) }}</td></tr>
            @endunless
          </tbody>
        </table>
      </div>
    </div>

    <div class="lt-pane" id="pd-desc" role="tabpanel" aria-labelledby="tab-desc" x-show="isDesc" x-cloak>
      <h2>{{ $product->name }}</h2>
      <div class="prose">{!! rich($product->description ?: $product->short_description) !!}</div>
    </div>

    @if($product->usage_guide)
      <div class="lt-pane" id="pd-use" role="tabpanel" aria-labelledby="tab-use" x-show="isUse" x-cloak>
        <h2 lang="bn">ব্যবহারবিধি</h2>
        <div class="prose" lang="bn">{!! rich($product->usage_guide) !!}</div>
      </div>
    @endif

    <div class="lt-pane" id="pd-faq" role="tabpanel" aria-labelledby="tab-faq" x-show="isFaq" x-cloak>
      <h2>Questions</h2>
      @foreach($questions as [$q, $a])
        <div class="faq-q"><b>{{ $q }}</b><p>{{ $a }}</p></div>
      @endforeach
      @if($hotlines)
        <p class="mt-3 mb-0">Have another question? Call <a href="tel:{{ preg_replace('/[^\d+]/', '', $hotlines[0]) }}" class="link-sf">{{ $hotlines[0] }}</a></p>
      @endif
    </div>

    <div class="lt-pane" id="pd-rev" role="tabpanel" aria-labelledby="tab-rev" x-show="isRev" x-cloak>
      <h2>Reviews ({{ $count }})</h2>
      @if($count)
        <div class="pd-rsum">
          <div>
            <div class="big">{{ number_format($avg, 1) }}</div>
            <div class="stars">@for($s = 1; $s <= 5; $s++)<svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $s <= round($avg) ? 'currentColor' : '#dcdde0' }}" aria-hidden="true">{!! $star !!}</svg>@endfor</div>
            <small class="text-muted">{{ $count }} {{ \Illuminate\Support\Str::plural('review', $count) }}</small>
          </div>
          <div class="pd-bars">
            @foreach($dist as $s => $n)
              <div>{{ $s }} star<span class="bar"><i style="width:{{ $count ? round($n / $count * 100) : 0 }}%"></i></span><span style="width:22px;text-align:right">{{ $n }}</span></div>
            @endforeach
          </div>
        </div>
        @foreach($reviews as $review)
          <div class="pd-review">
            <span class="av">{{ strtoupper(mb_substr($review->customer_name, 0, 1)) }}</span>
            <div>
              <strong>{{ $review->customer_name }}</strong>
              <span class="stars ms-2">@for($s = 1; $s <= 5; $s++)<svg width="12" height="12" viewBox="0 0 24 24" fill="{{ $s <= $review->rating ? 'currentColor' : '#dcdde0' }}" aria-hidden="true">{!! $star !!}</svg>@endfor</span>
              <div class="small text-muted">{{ $review->created_at->format('d M Y, h:i A') }}</div>
              @if($review->comment)<p>{{ $review->comment }}</p>@endif
            </div>
          </div>
        @endforeach
      @else
        <p class="text-muted mb-0">No reviews yet. Bought this battery? Tell other buyers how it performs.</p>
      @endif

      <form action="{{ route('product.review', $product) }}" method="POST" class="pd-form" x-data="ajaxForm" data-ajax="json" data-reset="1" @submit.prevent="send" :aria-busy="busyAttr">
        @csrf
        <h3>Write a review</h3>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="rvName" class="form-label">Your name</label>
            <input type="text" name="customer_name" id="rvName" class="form-control" required maxlength="100" autocomplete="name">
          </div>
          <div class="col-md-6">
            <span class="form-label d-block" id="rvRateLbl">Your rating</span>
            <span class="pd-rate" role="radiogroup" aria-labelledby="rvRateLbl">
              @for($s = 5; $s >= 1; $s--)
                <input type="radio" name="rating" id="rate{{ $s }}" value="{{ $s }}" {{ $s === 5 ? 'checked' : '' }}>
                <label for="rate{{ $s }}" aria-label="{{ $s }} stars"><svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">{!! $star !!}</svg></label>
              @endfor
            </span>
          </div>
          <div class="col-12">
            <label for="rvText" class="form-label">Your review</label>
            <textarea name="comment" id="rvText" rows="3" class="form-control" maxlength="2000" placeholder="How long have you used it, and how is the backup or starting power?"></textarea>
          </div>
          <div class="col-12"><button class="btn-sf blue">Submit review</button></div>
        </div>
      </form>
    </div>
  </div>

  @if($related->isNotEmpty())
    <section class="sf-sec">
      <div class="st-title">
        <h2>Related Products</h2>
        <p>More {{ $cat ? $cat->name : 'batteries' }} you may like.</p>
      </div>
      <div class="pgrid">
        @foreach($related->take(5) as $rel)
          @include('front.partials.product-card', ['product' => $rel])
        @endforeach
      </div>
    </section>
  @endif
</div>
</div>
@endsection
