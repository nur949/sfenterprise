@extends('front.layout')

@section('title', 'Leadership')
@section('meta_description', 'Messages from the Chairman, Managing Director and General Manager of '.setting('site_name', 'SF Enterprise').'.')

@push('head')
<style>
.lp-head{padding:28px 0 26px;border-bottom:1px solid var(--line)}
.lp-head h1{font-size:clamp(34px,4.4vw,52px);font-weight:700;color:var(--ink);margin:14px 0 8px}
.lp-head p{color:var(--muted);font-size:16px;max-width:62ch;margin:0}
.lp-jump{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
.lp-jump a{min-height:40px;display:inline-flex;align-items:center;padding:0 14px;border:1px solid var(--line-2);border-radius:var(--r);font-weight:500;font-size:14.5px}
.lp-jump a:hover{border-color:var(--ink)}
.lp{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,8fr);gap:56px;align-items:start;padding:56px 0;border-bottom:1px solid var(--line);scroll-margin-top:70px}
.lp:last-child{border-bottom:0}
.lp.rev{grid-template-columns:minmax(0,8fr) minmax(0,4fr)}
.lp.rev .lp-photo{order:2}
.lp-photo{position:sticky;top:76px}
.lp-photo figure{margin:0;border-radius:var(--r-lg);overflow:hidden;aspect-ratio:4/5;background:var(--soft)}
.lp-photo img{width:100%;height:100%;object-fit:cover;display:block}
.lp-photo b{display:block;font-family:var(--display);font-size:26px;font-weight:700;color:var(--ink);margin-top:14px;line-height:1.15}
.lp-photo span{display:block;margin-top:5px;font-size:17.5px;font-weight:700;color:var(--ink)}
/* "Message from the ..." label: large, heavy and brand green (client choice) with a short bar in front, so it reads before the quote */
.lp-role{display:flex;align-items:center;gap:12px;font-size:clamp(17px,1.7vw,21px);font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:#15803d;line-height:1.2;margin-bottom:16px}
.lp h2{font-size:clamp(26px,2.8vw,36px);font-weight:600;line-height:1.15;color:var(--ink);margin:0 0 22px;padding-left:22px;border-left:3px solid var(--red)}
.lp h2:lang(bn){line-height:1.45}
.lp .prose:lang(bn){font-size:17px}
@media(max-width:991.98px){
  .lp{grid-template-columns:minmax(0,1fr);gap:24px;padding:40px 0}
  .lp.rev{grid-template-columns:minmax(0,1fr)}
  .lp.rev .lp-photo{order:0}
  .lp-photo{position:static;max-width:280px}
}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <header class="lp-head">
    <nav class="sf-crumb" aria-label="Breadcrumb" style="padding-top:0"><a href="{{ route('home') }}">Home</a>{!! icon('chevron-right', 12) !!}<span>Leadership</span></nav>
    <h1>{{ setting('leaders_heading') ?: 'From our leadership' }}</h1>
    <p>Messages from the people who run {{ setting('site_name', 'SF Enterprise') }}.</p>
    <nav class="lp-jump" aria-label="Jump to message">
      @foreach($leaders as $role => $l)
        <a href="#{{ $role }}">{{ $l['label'] }}</a>
      @endforeach
    </nav>
  </header>

  @foreach($leaders as $role => $l)
    <article class="lp {{ $loop->even ? 'rev' : '' }}" id="{{ $role }}" aria-labelledby="lp-{{ $role }}-h">
      <div class="lp-photo">
        <figure><img src="{{ $l['photo'] }}" alt="{{ $l['name'] }}, {{ $l['title'] }}" width="800" height="1000" @unless($loop->first) loading="lazy" @endunless></figure>
        <b>{{ $l['name'] }}</b>
        <span>{{ $l['title'] }}</span>
      </div>
      <div>
        <div class="lp-role">Message from the {{ $l['label'] }}</div>
        <h2 id="lp-{{ $role }}-h" lang="{{ $l['lang'] }}">{{ $l['quote'] }}</h2>
        <div class="prose" lang="{{ $l['lang'] }}">
          @foreach(preg_split("/\R\s*\R/", trim($l['message'])) as $para)
            <p>{{ trim($para) }}</p>
          @endforeach
        </div>
      </div>
    </article>
  @endforeach
</div>
@endsection
