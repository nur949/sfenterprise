@extends('front.layout')

@section('title', setting('site_name', 'SF Enterprise').' | '.setting('site_tagline', 'Pollo Supreme and Nexcell batteries'))

@php
  $siteName = setting('site_name', 'SF Enterprise');
  $hotline = trim(explode(',', (string) setting('hotline'))[0] ?? '');
  $telLink = $hotline ? 'tel:'.preg_replace('/[^\d+]/', '', $hotline) : route('track');
  // Two promo banners beside the slider (1280 x 760 WebP, sources in scripts/mini-banners). Image and link can be overridden in settings.
  $sideCards = [
    [setting('home_side_1_image', 'images/sf/banners/mini-exchange.webp'), setting('home_side_1_title', 'Exchange Offer: bring your old battery and pay less'), setting('home_side_1_link', route('collection', 'deals'))],
    [setting('home_side_2_image', 'images/sf/banners/mini-dealer.webp'), setting('home_side_2_title', 'Dealer Price: trade rate for shops and installers'), setting('home_side_2_link', route('collection', 'wholesale'))],
  ];
  // With the dealer system off, the Dealer Price banner goes and the exchange banner takes the full height.
  if (! dealers_enabled()) {
      $sideCards = array_slice($sideCards, 0, 1);
  }
  // Featured category: one picture tile per battery type, using the category's own image
  // (product photo as a fallback). More categories than fit turn the row into a carousel.
  $tiles = $catTiles->map(fn ($t) => [
      $t['cat']->name,
      $t['url'],
      $t['cat']->image && is_file(public_path($t['cat']->image)) ? asset($t['cat']->image) : $t['image'],
  ])->all();
@endphp

@push('head')
<style>
/* hero: banner slider (9 of 12 columns) with two promo cards beside it */
.hero{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:12px}
.bn{grid-column:span 9;position:relative;border-radius:var(--r-lg);overflow:hidden;background:#fff}
.bn-track{position:relative;aspect-ratio:1920/766;height:100%}
.bn-slide{position:absolute;inset:0;opacity:0;visibility:hidden;transition:opacity .5s ease,visibility .5s}
.bn-slide.on{opacity:1;visibility:visible}
.bn-slide a,.bn-slide img{display:block;width:100%;height:100%}
.bn-slide img{object-fit:cover}
.bn-dots{position:absolute;left:0;right:0;bottom:16px;z-index:3;display:flex;justify-content:center;gap:2px}
.bn-dots button{width:22px;height:22px;border:0;background:none;padding:0;display:flex;align-items:center;justify-content:center}
.bn-dots button:before{content:"";display:block;width:12px;height:12px;border-radius:50%;border:2px solid #808080;background:transparent;transition:background .2s}
.bn-dots button.on:before{background:#808080}
.hero-side{grid-column:span 3;display:grid;grid-template-rows:1fr 1fr;gap:12px}
/* Dealer system off: the slider takes the full width on desktop; the exchange banner shows below it on smaller screens. */
.hero.solo .bn{grid-column:1/-1}
.hero.solo .hero-side{display:none}
.hs{position:relative;display:block;border-radius:var(--r-lg);overflow:hidden;background:var(--main);min-height:0}
.hs img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .3s ease}
.hs:hover img{transform:scale(1.03)}

/* notice marquee */
.notice{background:#fff;border-radius:var(--r-lg);padding:8px;overflow:hidden;white-space:nowrap;font-size:14px}
.notice span{display:inline-block;padding-left:100%;animation:notice 30s linear infinite}
.notice:hover span{animation-play-state:paused}
.notice.has-label{display:flex;align-items:center;gap:10px;padding:0 8px 0 0}
.notice .nlabel{flex:0 0 auto;align-self:stretch;display:flex;align-items:center;padding:8px 12px;background:var(--accent);color:#fff;font-weight:600;font-size:13px;border-radius:var(--r-lg) 0 0 var(--r-lg)}
.notice .nrun{flex:1;min-width:0;overflow:hidden;padding:8px 0}
.notice .nrun a:hover{color:var(--accent);text-decoration:underline}
.notice .nrun i{font-style:normal;color:var(--line-2);margin:0 14px}
@keyframes notice{to{transform:translateX(-100%)}}


/* featured category icon grid */
.fcat-wrap{position:relative}
.fcat{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 5 * 14px) / 6);gap:14px;justify-content:center;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;padding:2px}
.fcat::-webkit-scrollbar{display:none}
.fcat a{position:relative;display:block;scroll-snap-align:start;min-width:0;aspect-ratio:1/1;border-radius:var(--r-lg);overflow:hidden;background:var(--page)}
.fcat img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
.fcat span{position:absolute;left:8px;right:8px;bottom:8px;padding:6px 8px;border-radius:var(--r);background:rgba(8,22,33,.78);color:#fff;font-size:13px;font-weight:600;line-height:1.25;text-align:center;transition:background .18s}
.fcat a:hover img{transform:scale(1.05)}
.fcat a:hover span{background:var(--accent)}
.fcat a:focus-visible{outline-offset:3px}
.fcat-nav{position:absolute;top:50%;z-index:3;width:38px;height:38px;margin-top:-22px;border-radius:50%;border:1px solid var(--line-2);background:#fff;color:var(--text);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(8,22,33,.12)}
.fcat-nav:hover{background:var(--second);border-color:var(--second);color:#fff}
.fcat-nav.prev{left:-14px}.fcat-nav.next{right:-14px}
.fcat-nav:disabled{display:none}

/* featured comparisons */
.cmpg{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.cmpc{display:flex;flex-direction:column;background:#fff;border-radius:var(--r);padding:20px}
.cmpc .pair{display:flex;justify-content:space-between;gap:20px;margin-bottom:12px}
.cmpc .pair>a{flex:1;min-width:0}
.cmpc figure{margin:0 0 8px;background:var(--page);aspect-ratio:4/3;overflow:hidden;border-radius:var(--r-lg)}
.cmpc figure img{width:100%;height:100%;object-fit:cover;display:block}
.cmpc h3{font-size:14px;font-weight:400;margin:0;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden}
.cmpc .p{text-align:center;color:var(--accent);font-weight:700;margin-top:16px}
.cmpc .pair>a:hover h3{color:var(--accent)}
.cmpc .btn-sf{width:100%;margin-top:auto}

/* upcoming brand highlight */
.soon{position:relative;display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;gap:28px;padding:28px 32px;border-radius:var(--r);background:#0b0b0d;color:#fff;overflow:hidden}
.soon:before{content:"";position:absolute;right:-60px;top:-40px;bottom:-40px;width:42%;background:#d71920;transform:skewX(-18deg)}
.soon>*{position:relative}
.soon-mark{font-size:56px;font-weight:700;font-style:italic;letter-spacing:2px;line-height:1;color:#fff}
.soon-mark span{color:#e3262e}
.soon-mark img{display:block;height:64px;width:auto}
.soon-tag{display:inline-block;margin-bottom:6px;padding:4px 10px;border-radius:4px;background:#e3262e;color:#fff;font-size:12px;font-weight:600;letter-spacing:.6px;text-transform:uppercase}
.soon h2{font-size:24px;font-weight:700;margin:0 0 4px;line-height:1.25}
.soon p{margin:0;color:rgba(255,255,255,.75);font-size:15px;max-width:60ch}
.soon .go{display:inline-flex;align-items:center;gap:8px;min-height:48px;padding:0 22px;border-radius:var(--r);background:#fff;color:#0b0b0d;font-weight:600;white-space:nowrap}
.soon .go:hover{background:#ffe1e2}
/* location band */
.loc{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:32px;border-radius:var(--r);color:#fff;background:linear-gradient(120deg,#0bc1e9,#3749bb,#00237e)}
.loc .l{display:flex;align-items:center;gap:20px}
.loc h2{font-size:30px;font-weight:700;margin:0;line-height:1.2}
.loc p{margin:0;font-size:16px}
.loc .go{display:inline-flex;align-items:center;gap:8px;min-height:52px;padding:0 24px;border-radius:999px;background:#fcb700;color:#1f1600;font-weight:600;font-size:17px;white-space:nowrap}
.loc .go:hover{background:#e6a700}

[data-rv]{opacity:0;transform:translateY(30px) scale(.97);transition:opacity .6s ease,transform .7s cubic-bezier(.2,.7,.2,1)}
[data-rv].rv-in{opacity:1;transform:none}
.gl-strip{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}
.gl-strip a{display:block;aspect-ratio:4/3;border-radius:var(--r);overflow:hidden;background:var(--page)}
.gl-strip img{width:100%;height:100%;object-fit:cover;transition:transform .35s ease}
.gl-strip a:hover img{transform:scale(1.05)}
@media(max-width:767.98px){.gl-strip{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.gl-strip a:nth-child(n+7){display:none}}

/* about accordion */
.acc{background:#fff;border-radius:var(--r-lg)}
.acc summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;cursor:pointer}
.acc summary::-webkit-details-marker{display:none}
.acc summary h2{font-size:24px;font-weight:600;margin:0}
.acc summary svg{flex:0 0 auto;transition:transform .18s}
.acc[open] summary svg{transform:rotate(180deg)}
.acc .in{padding:0 20px 20px;font-size:14px;color:#1f2937}
.acc .in h3{font-size:20px;font-weight:600;margin:20px 0 8px}
.acc .in p{margin:0}

@media(max-width:1199.98px){
  .fcat{grid-auto-columns:calc((100% - 4 * 14px) / 5)}
  .cmpg{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:991.98px){
  .hero{gap:20px}
  .bn{grid-column:1/-1}
  .hero-side{grid-column:1/-1;grid-template-columns:repeat(2,minmax(0,1fr));grid-template-rows:none;gap:20px}
  .hero.solo .hero-side{display:grid;grid-template-columns:minmax(0,1fr)}
  .acc summary h2{font-size:18px}
}
@media(max-width:767.98px){
  .soon{grid-template-columns:minmax(0,1fr);gap:16px;padding:24px 20px;text-align:center}
  .soon:before{top:auto;bottom:0;left:0;right:0;width:auto;height:6px;transform:none}
  .soon-mark{font-size:44px}
  .soon-mark img{margin:0 auto;height:52px}
  .soon h2{font-size:20px}
  .soon p{font-size:14px;margin:0 auto}
  .soon .go{justify-self:center}
  .fcat{grid-auto-columns:calc((100% - 3 * 12px) / 4);gap:12px;justify-content:start}
  .fcat-nav{display:none}
  .cmpg{grid-template-columns:minmax(0,1fr);gap:12px}
  .loc{flex-direction:column;text-align:center;padding:28px 20px}
  .loc .l{flex-direction:column}
  .loc h2{font-size:24px}
  .loc p{font-size:14px}
  .loc .go{min-height:46px;font-size:15px}
  .acc summary h2{font-size:15px}
  .acc .in{font-size:13px}
  .acc .in h3{font-size:17px}
}
@media(max-width:575.98px){
  .hero-side{gap:12px}
  .fcat{grid-auto-columns:calc((100% - 2 * 10px) / 2.7);gap:10px}
  .fcat span{left:5px;right:5px;bottom:5px;padding:5px 4px;font-size:11.5px}
  .cmpc{padding:12px}
  .cmpc .pair{gap:12px}
  .cmpc h3{font-size:12px}
  .cmpc .p{font-size:14px;margin-top:10px}
}
@media(max-width:319.98px){
  .fcat{grid-auto-columns:calc((100% - 10px) / 2.2)}
}
.vid{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:32px;align-items:center}
.vid-box{position:relative;aspect-ratio:16/9;border-radius:var(--r);overflow:hidden;background:#000}
.vid-box img,.vid-box iframe{position:absolute;inset:0;width:100%;height:100%;border:0;object-fit:cover}
.vid-play{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:68px;height:68px;border-radius:50%;border:0;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;padding-left:4px;transition:transform .2s}
.vid-play:hover,.vid-play:focus-visible{transform:translate(-50%,-50%) scale(1.06)}
.vid h2{font-size:28px;font-weight:700;margin:0 0 10px}
.vid p{color:var(--muted);margin:0 0 16px;max-width:60ch}
.vid ul{list-style:none;padding:0;margin:0;display:grid;gap:10px}
.vid li{display:flex;gap:10px;align-items:flex-start}
.vid li svg{flex:0 0 auto;color:var(--accent);margin-top:2px}
@media(max-width:991.98px){
  .vid{grid-template-columns:minmax(0,1fr);gap:18px}
  .vid h2{font-size:22px}
}
</style>
@endpush

@section('content')

<h1 class="visually-hidden">{{ $siteName }}: {{ setting('site_tagline', 'Pollo Supreme and Nexcell batteries') }}</h1>

<section class="container-xl container sf-sec">
  <div class="hero {{ count($sideCards) === 1 ? 'solo' : '' }}">
    {{-- Banner slider: each slide is an admin-uploaded image (1920 x 720) linking to its page --}}
    @if($sliders->isNotEmpty())
      <div class="bn" x-data="banner" @mouseenter="pause" @mouseleave="resume" @focusin="pause" @focusout="resume" @touchstart.passive="touchStart" @touchend.passive="touchEnd" aria-roledescription="carousel" aria-label="Featured batteries">
        <div class="bn-track">
          @foreach($sliders as $slide)
            <div class="bn-slide {{ $loop->first ? 'on' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $sliders->count() }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
              <a href="{{ $slide->link ?: route('categories') }}" @unless($loop->first) tabindex="-1" @endunless>
                <img src="{{ asset($slide->image) }}{{ is_file(public_path($slide->image)) ? '?v='.filemtime(public_path($slide->image)) : '' }}" alt="{{ trim(str_replace('|', ' ', $slide->title).'. '.$slide->subtitle, '. ') }}" width="1920" height="766" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
              </a>
            </div>
          @endforeach
        </div>
        @if($sliders->count() > 1)
          <div class="bn-dots">
            @foreach($sliders as $slide)
              <button type="button" class="{{ $loop->first ? 'on' : '' }}" data-i="{{ $loop->index }}" @click="goTo" aria-label="Show banner {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
            @endforeach
          </div>
        @endif
      </div>
    @endif

    <div class="hero-side">
      @foreach($sideCards as [$image, $title, $link])
        <a href="{{ $link }}" class="hs">
          <img src="{{ asset($image) }}" alt="{{ $title }}" width="640" height="380" @if($loop->first) fetchpriority="high" @endif>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- Notices and job circulars run in the announcement ticker under the menu (partials/announce). --}}

{{-- Featured category --}}
<section class="container-xl container sf-sec" aria-labelledby="fcatH">
  <div class="st-title">
    <h2 id="fcatH">Featured Category</h2>
    <p>Get Your Desired Battery from Featured Category!</p>
  </div>
  <div class="fcat-wrap" x-data="rail">
    <button type="button" class="fcat-nav prev" @click="prev" :disabled="atStart" aria-label="Scroll back">{!! icon('chevron-left', 18) !!}</button>
    <div class="fcat" x-ref="track" @scroll.passive="update" role="region" aria-label="Featured categories" tabindex="0">
      @foreach($tiles as [$name, $url, $img])
        <a href="{{ $url }}" aria-label="{{ $name }}">
          <img src="{{ $img }}" alt="{{ $name }}" width="700" height="1000" loading="lazy">
          <span aria-hidden="true">{{ $name }}</span>
        </a>
      @endforeach
    </div>
    <button type="button" class="fcat-nav next" @click="next" :disabled="atEnd" aria-label="Scroll forward">{!! icon('chevron-right', 18) !!}</button>
  </div>
</section>


{{-- Promise to dealers: the company's core message --}}
@include('front.partials.dealer-promise')

{{-- Upcoming brand: name, logo and copy come from settings so it can be switched off or replaced later --}}
@php
  $soonBrand = setting('coming_brand_name', 'VOXA');
  $soonLogo = setting('coming_brand_logo');
  $soonLink = setting('whatsapp') ? 'https://wa.me/'.setting('whatsapp') : $telLink;
@endphp
@if($soonBrand && setting('coming_brand_enabled', '1') === '1')
<section class="container-xl container sf-sec" aria-labelledby="soonH">
  <div class="soon">
    <div class="soon-mark" aria-hidden="true">
      @if($soonLogo && is_file(public_path($soonLogo)))<img src="{{ asset($soonLogo) }}" alt="" width="240" height="64">@else{{ mb_substr($soonBrand, 0, -1) }}<span>{{ mb_substr($soonBrand, -1) }}</span>@endif
    </div>
    <div>
      <span class="soon-tag">Coming Soon</span>
      <h2 id="soonH">{{ setting('coming_brand_title', $soonBrand.' batteries are coming to '.$siteName) }}</h2>
      <p>{{ setting('coming_brand_text', 'A new battery brand joins our range soon. Dealers and installers can register interest now and get first stock.') }}</p>
    </div>
    <a href="{{ $soonLink }}" class="go" @if(str_starts_with($soonLink, 'http')) target="_blank" rel="noopener" @endif>Get Notified {!! icon('arrow-right', 16) !!}</a>
  </div>
</section>
@endif

{{-- Featured comparisons --}}
@if($comparisons->isNotEmpty())
<section class="container-xl container sf-sec" aria-labelledby="cmpH">
  <div class="st-title">
    <h2 id="cmpH">Featured Comparisons</h2>
    <p>Compare &amp; Choose Your Desired Battery!</p>
  </div>
  <div class="cmpg">
    @foreach($comparisons->take(max(3, intdiv($comparisons->count(), 3) * 3)) as [$a, $b])
      <div class="cmpc">
        <div class="pair">
          @foreach([$a, $b] as $p)
            <a href="{{ route('product', $p->slug) }}">
              <figure><img src="{{ $p->image_url }}" alt="" width="200" height="200" loading="lazy"></figure>
              <h3>{{ $p->name }}</h3>
              @unless(prices_hidden())<div class="p">{{ bdt($p->price) }}</div>@endunless
            </a>
          @endforeach
        </div>
        <a href="{{ route('compare', ['p' => [$a->slug, $b->slug]]) }}" class="btn-sf soft">Comparison</a>
      </div>
    @endforeach
  </div>
</section>
@endif

{{-- Visit the office --}}
@if(dealers_enabled())
<section class="container-xl container sf-sec">
  <div class="loc">
    <div class="l">
      {!! icon('map-pin', 40) !!}
      <div>
        <h2>{{ setting('home_location_title', 'Buy From a Dealer Near You') }}</h2>
        <p>{{ setting('home_location_text', 'Shops across Bangladesh stock our batteries. Find the nearest one and buy over the counter.') }}</p>
      </div>
    </div>
    <a href="{{ route('dealers') }}" class="go">Find a Dealer {!! icon('search', 18) !!}</a>
  </div>
</section>
@endif

{{-- Featured products --}}
@if($featured->isNotEmpty())
<section class="container-xl container sf-sec" aria-labelledby="featH">
  <div class="st-title">
    <h2 id="featH">Featured Products</h2>
    <p>Check &amp; Get Your Desired Battery!</p>
  </div>
  <div class="pgrid">
    @foreach($featured->take(10) as $product)
      @include('front.partials.product-card', ['product' => $product])
    @endforeach
  </div>
</section>
@endif

{{-- Batteries by use: real vehicle or place on the left, products on the right --}}
@if($useTabs->isNotEmpty())
  <div class="container-xl container sf-sec" style="padding-bottom:0">
    <div class="st-title" style="margin-bottom:0">
      <h2>Batteries by Use</h2>
      <p>Pick by the vehicle or place the battery goes into.</p>
    </div>
  </div>
  @include('front.partials.use-sections')
@endif

{{-- Home video (Settings > Home Video): the player loads only when it comes into view or play is pressed --}}
@if($video = youtube_video(setting('promo_youtube')))
<section class="container-xl container sf-sec" aria-labelledby="vidH">
  <div class="vid">
    <div class="vid-box" x-data="ytFacade" data-embed="{{ $video['embed'] }}" data-title="{{ setting('promo_video_title', 'SF Enterprise video') }}">
      <img src="{{ $video['thumb'] }}" alt="" loading="lazy" width="480" height="360">
      <button type="button" class="vid-play" @click="play" aria-label="Play video">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14z"/></svg>
      </button>
    </div>
    <div>
      <h2 id="vidH">{{ setting('promo_video_title', 'See SF Enterprise in action') }}</h2>
      @if(setting('promo_video_text'))<p>{{ setting('promo_video_text') }}</p>@endif
      @php
        $videoPoints = array_slice(array_filter(array_map('trim', preg_split('/\R/', (string) setting('promo_video_points')))), 0, 3);
      @endphp
      @if($videoPoints)
        <ul>
          @foreach($videoPoints as $point)
            <li>{!! icon('check', 18) !!}<span>{{ $point }}</span></li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</section>
@endif

{{-- Leadership messages --}}
@if(\App\Support\Leadership::enabled())
  @include('front.partials.leadership')
@endif

{{-- Photo gallery preview --}}
@if($galleryPhotos->isNotEmpty())
<section class="container-xl container sf-sec" aria-labelledby="galH">
  <div class="st-title">
    <h2 id="galH">Photo Gallery</h2>
    <p>Dealer visits, handovers and our team across Bangladesh.</p>
  </div>
  <div class="gl-strip" x-data="reveal">
    @foreach($galleryPhotos as $photo)
      <a href="{{ route('gallery') }}" data-rv aria-label="Open the photo gallery"><img src="{{ asset($photo->thumb) }}" alt="{{ $photo->caption ?: 'SF Enterprise photo' }}" width="640" height="480" loading="lazy"></a>
    @endforeach
  </div>
  <div class="text-center mt-3"><a href="{{ route('gallery') }}" class="btn-sf soft">View all photos</a></div>
</section>
@endif

{{-- About (open by default, like a store intro) --}}
<section class="container-xl container sf-sec">
  <details class="acc" open>
    <summary><h2>{{ setting('home_about_title', 'Trusted Battery Marketer in Bangladesh: '.$siteName) }}</h2> {!! icon('chevron-down', 20) !!}</summary>
    <div class="in">
      <p>{{ setting('home_about', $siteName.' markets Pollo Supreme and Nexcell batteries from Arambagh, Dhaka. We supply IPS and inverter batteries, car and jeep batteries, solar batteries, and deep cycle batteries for easy bikes and battery rickshaws, with a printed warranty on every battery and cash on delivery across Bangladesh.') }}</p>
      <h3>Best IPS Battery Shop in Dhaka</h3>
      <p>Load shedding needs a battery that holds its backup year after year. Our tubular IPS batteries run from 100Ah to 230Ah and carry up to 30 months warranty. Tell us your IPS size and the load you run, and we will match the capacity so you do not overpay.</p>
      <h3>Car, Jeep and Micro Bus Batteries</h3>
      <p>Pollo Supreme starting batteries come dry charged in common sizes like NS60L, NS70 and NX 120-7. Every battery can be ordered with or without electrolyte, and fitting can be added if you want it done for you.</p>
      <h3>Easy Bike and Battery Rickshaw Batteries</h3>
      <p>Deep cycle and powder batteries built for long daily runs. Rickshaws run on a set, so call us with how many your vehicle takes and we price the full set, with old battery exchange.</p>
      <h3>Dealer Supply and Fast Delivery</h3>
      <p>Shops, garages and installers get trade pricing and regular stock. Orders inside Dhaka usually arrive within 24 hours; outside Dhaka in 48 to 72 hours.</p>
    </div>
  </details>
</section>

@endsection
