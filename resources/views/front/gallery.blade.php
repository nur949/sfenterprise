@extends('front.layout')

@section('title', 'Photo Gallery')
@section('meta_description', 'Photos from SF Enterprise: dealer visits, product handovers, events and our team across Bangladesh.')

@push('head')
<style>
.gl-head{background:#fff;border-radius:var(--r);padding:20px 24px;box-shadow:0 1px 2px rgba(16,24,40,.06);margin-bottom:16px}
.gl-head h1{font-size:26px;font-weight:700;margin:0 0 4px}
.gl-head p{margin:0;color:#4b5563}
.gl-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
.gl-tabs a{display:inline-flex;align-items:center;min-height:40px;padding:0 14px;border:1px solid var(--line-2);border-radius:var(--r);font-weight:500;font-size:14.5px}
.gl-tabs a.on{background:var(--ink);border-color:var(--ink);color:#fff}
.gl-grid{column-count:4;column-gap:12px}
/* Photos slide up and fade in as they scroll into view (ui.js reveal). */
[data-rv]{opacity:0;transform:translateY(36px) scale(.97);transition:opacity .6s ease,transform .7s cubic-bezier(.2,.7,.2,1)}
[data-rv].rv-in{opacity:1;transform:none}
.lb figure{animation:lbIn .28s ease}
@keyframes lbIn{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:none}}
.gl-item{display:block;width:100%;margin:0 0 12px;padding:0;border:0;background:var(--page);border-radius:var(--r);overflow:hidden;break-inside:avoid;cursor:zoom-in;position:relative}
.gl-item img{display:block;width:100%;height:auto;transition:transform .35s ease}
.gl-item:hover img{transform:scale(1.04)}
.gl-item:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.gl-item figcaption{position:absolute;left:0;right:0;bottom:0;padding:18px 10px 8px;background:linear-gradient(transparent,rgba(0,0,0,.65));color:#fff;font-size:13px;text-align:left}
.lb{position:fixed;inset:0;z-index:2100;background:rgba(5,10,15,.94);display:flex;align-items:center;justify-content:center}
.lb figure{margin:0;max-width:min(1200px,92vw);max-height:86vh;display:flex;flex-direction:column;align-items:center}
.lb img{max-width:100%;max-height:80vh;object-fit:contain;border-radius:4px;user-select:none}
.lb figcaption{color:#e5e7eb;font-size:14px;margin-top:10px;text-align:center}
.lb .ct{position:absolute;top:16px;left:20px;color:#cbd5e1;font-size:14px}
.lb button{position:absolute;width:48px;height:48px;border:0;border-radius:50%;background:rgba(255,255,255,.12);color:#fff;display:flex;align-items:center;justify-content:center}
.lb button:hover{background:rgba(255,255,255,.25)}
.lb .x{top:12px;right:14px}
.lb .pv{left:16px;top:50%;margin-top:-24px}
.lb .nx{right:16px;top:50%;margin-top:-24px}
@media(max-width:991.98px){.gl-grid{column-count:3}}
@media(max-width:575.98px){
  .gl-head{padding:16px}
  .gl-head h1{font-size:22px}
  .gl-grid{column-count:2;column-gap:8px}
  .gl-item{margin-bottom:8px}
  .lb .pv,.lb .nx{top:auto;bottom:20px;margin:0}
  .lb .pv{left:calc(50% - 60px)}.lb .nx{right:calc(50% - 60px)}
}
</style>
@endpush

@section('content')
<div class="container-xl container" x-data="lightbox" @keydown.window="onKey">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<span>Photo Gallery</span>
  </nav>

  <div class="gl-head">
    <h1>Photo Gallery</h1>
    <p>Dealer visits, product handovers and our team at work across Bangladesh.</p>
    @if($albums->isNotEmpty())
      <nav class="gl-tabs" aria-label="Album">
        <a href="{{ route('gallery') }}" class="{{ $album ? '' : 'on' }}">All photos</a>
        @foreach($albums as $key => $label)
          <a href="{{ route('gallery', ['album' => $key]) }}" class="{{ $album === $key ? 'on' : '' }}">{{ $label }}</a>
        @endforeach
      </nav>
    @endif
  </div>

  @if($photos->isEmpty())
    <div class="sf-empty">{!! icon('grid', 40) !!}<h2>Photos coming soon</h2></div>
  @else
    <div class="gl-grid" x-data="reveal">
      @foreach($photos as $photo)
        <figure class="m-0" data-rv>
          <button type="button" class="gl-item" data-i="{{ $loop->index }}" data-full="{{ asset($photo->image) }}" data-caption="{{ $photo->caption }}" @click="open" aria-label="Open photo {{ $loop->iteration }}{{ $photo->caption ? ': '.$photo->caption : '' }}">
            <img src="{{ asset($photo->thumb) }}" alt="{{ $photo->caption ?: 'SF Enterprise photo '.$loop->iteration }}" width="640" height="{{ (int) round($photo->height * 640 / max(1, $photo->width)) }}" loading="lazy">
            @if($photo->caption)<figcaption>{{ $photo->caption }}</figcaption>@endif
          </button>
        </figure>
      @endforeach
    </div>
  @endif

  <div class="lb" x-show="isOpen" x-cloak role="dialog" aria-modal="true" aria-label="Photo viewer" @click.self="close" @touchstart.passive="touchStart" @touchend.passive="touchEnd">
    <span class="ct" x-text="counter"></span>
    <figure>
      <img :src="src" :alt="caption" alt="">
      <figcaption x-show="hasCaption" x-text="caption"></figcaption>
    </figure>
    <button type="button" class="x" @click="close" x-ref="closeBtn" aria-label="Close">{!! icon('x', 22) !!}</button>
    <button type="button" class="pv" @click="prev" aria-label="Previous photo">{!! icon('chevron-left', 24) !!}</button>
    <button type="button" class="nx" @click="next" aria-label="Next photo">{!! icon('chevron-right', 24) !!}</button>
  </div>
</div>
@endsection
