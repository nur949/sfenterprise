@extends('front.layout')

@section('title', 'All batteries')

@php
  $counts = \App\Models\Product::where('is_active', true)->selectRaw('category_id, count(*) as n')->groupBy('category_id')->pluck('n', 'category_id');
  $covers = \App\Models\Product::where('is_active', true)->orderByDesc('is_featured')->orderBy('id')->get(['id', 'category_id', 'image'])->groupBy('category_id')->map->first();
@endphp

@push('head')
<style>
.cx-head{padding:28px 0 26px;border-bottom:1px solid var(--line)}
.cx-head h1{font-size:clamp(34px,4.4vw,52px);font-weight:700;color:var(--ink);margin:0 0 8px}
.cx-head p{color:var(--muted);font-size:16px;max-width:60ch;margin:0}
.cx{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin-top:28px}
.cx-card{display:grid;grid-template-columns:minmax(0,1fr) 200px;border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden;transition:border-color .18s,box-shadow .18s}
.cx-card:hover{border-color:var(--line-2);box-shadow:0 10px 26px rgba(22,24,29,.08)}
.cx-card .bd{padding:24px;display:flex;flex-direction:column;gap:6px}
.cx-card .ic{width:44px;height:44px;border-radius:var(--r);background:var(--red-soft);color:var(--red);display:flex;align-items:center;justify-content:center;margin-bottom:8px}
.cx-card h2{font-size:26px;font-weight:700;color:var(--ink);margin:0}
.cx-card .n{color:var(--muted);font-size:14.5px}
.cx-card ul{list-style:none;padding:0;margin:8px 0 0;display:flex;flex-wrap:wrap;gap:6px}
.cx-card ul a{font-size:13.5px;border:1px solid var(--line-2);border-radius:4px;padding:5px 9px;color:var(--ink-3)}
.cx-card ul a:hover{border-color:var(--ink)}
.cx-card .go{margin-top:auto;padding-top:12px}
.cx-card .img{background:var(--soft)}
.cx-card .img img{width:100%;height:100%;object-fit:cover}
.cx-more{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
@media(max-width:991.98px){.cx{grid-template-columns:minmax(0,1fr)}}
@media(max-width:575.98px){
  .cx-card{grid-template-columns:minmax(0,1fr) 110px}
  .cx-card .bd{padding:16px}
  .cx-card h2{font-size:21px}
  .cx-card .ic{display:none}
}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <header class="cx-head">
    <nav class="sf-crumb" aria-label="Breadcrumb" style="padding-top:0;margin-bottom:14px"><a href="{{ route('home') }}">Home</a>{!! icon('chevron-right', 12) !!}<span>All batteries</span></nav>
    <h1>All batteries</h1>
    <p>Choose by what the battery powers. Not sure? Call us with your IPS, vehicle or solar panel details.</p>
  </header>

  <div class="cx">
    @foreach($menu as $cat)
      @php
        $ids = array_merge([$cat->id], $cat->activeChildren->pluck('id')->all());
        $n = collect($ids)->sum(fn ($id) => $counts[$id] ?? 0);
        $cover = collect($ids)->map(fn ($id) => $covers[$id] ?? null)->filter()->first();
      @endphp
      <article class="cx-card">
        <div class="bd">
          <span class="ic">{!! icon($cat->icon_key, 22) !!}</span>
          <h2><a href="{{ route('category', $cat->slug) }}">{{ $cat->name }}</a></h2>
          <div class="n">{{ $n }} {{ \Illuminate\Support\Str::plural('model', $n) }}</div>
          @if($cat->activeChildren->isNotEmpty())
            <ul>
              @foreach($cat->activeChildren as $sub)
                <li><a href="{{ route('category', $sub->slug) }}">{{ $sub->name }}</a></li>
              @endforeach
            </ul>
          @endif
          <div class="go"><a href="{{ route('category', $cat->slug) }}" class="link-sf">Shop {{ $cat->name }} {!! icon('arrow-right', 15) !!}</a></div>
        </div>
        <a href="{{ route('category', $cat->slug) }}" class="img" tabindex="-1" aria-hidden="true">
          @if($cover)<img src="{{ $cover->image_url }}" alt="" loading="lazy" width="400" height="400">@endif
        </a>
      </article>
    @endforeach
  </div>

  <section class="sf-sec">
    <div class="sf-head"><h2>Collections</h2></div>
    <div class="cx-more">
      @foreach(array_merge(['best-sellers', 'new-arrivals', 'deals', 'premium'], dealers_enabled() ? ['wholesale'] : []) as $slug)
        @php $col = \App\Models\Product::COLLECTIONS[$slug]; @endphp
        <a href="{{ route('collection', $slug) }}" class="btn-sf ghost">{!! icon($col[5], 16) !!} {{ $col[1] }}</a>
      @endforeach
      <a href="{{ route('wishlist') }}" class="btn-sf ghost">{!! icon('heart', 16) !!} Saved</a>
    </div>
  </section>
</div>
@endsection
