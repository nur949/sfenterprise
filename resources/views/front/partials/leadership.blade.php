{{-- Leadership messages (Chairman, MD, GM) with tabs. Data: App\Support\Leadership, edited in admin settings. --}}
@php
  $leaders = \App\Support\Leadership::all();
  // The teaser skips short openers (Bismillah, a one-line greeting) and shows the first real paragraph.
  $firstPara = function ($text) {
      $paras = array_values(array_filter(array_map('trim', preg_split("/\R\s*\R/", trim($text)))));

      return collect($paras)->first(fn ($p) => mb_strlen($p) >= 150) ?? ($paras[0] ?? '');
  };
@endphp
<section class="container-xl container sf-sec ld-sec" x-data="tabset" aria-labelledby="ldHeading">
  <div class="sf-head">
    <div>
      <h2 id="ldHeading">{{ setting('leaders_heading') ?: 'From our leadership' }}</h2>
      <p>The people behind {{ setting('site_name', 'SF Enterprise') }}, on how we sell and support every battery.</p>
    </div>
    <div class="ld-tabs" role="tablist" aria-label="Leadership messages" @keydown="onKey">
      @foreach($leaders as $role => $l)
        <button type="button" role="tab" id="ld-tab-{{ $role }}" data-i="{{ $loop->index }}" @click="select" aria-controls="ld-panel-{{ $role }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}">{{ $l['label'] }}</button>
      @endforeach
    </div>
  </div>

  @foreach($leaders as $role => $l)
    <article class="ld" id="ld-panel-{{ $role }}" role="tabpanel" aria-labelledby="ld-tab-{{ $role }}" data-panel="{{ $loop->index }}" @unless($loop->first) hidden @endunless>
      <figure class="ld-photo">
        <img src="{{ $l['photo'] }}" alt="{{ $l['name'] }}, {{ $l['title'] }}" width="800" height="1000" loading="lazy">
      </figure>
      <div class="ld-body">
        <div class="ld-role">Message from the {{ $l['label'] }}</div>
        <blockquote class="ld-quote" lang="{{ $l['lang'] }}">{{ $l['quote'] }}</blockquote>
        <p class="ld-text" lang="{{ $l['lang'] }}">{{ $firstPara($l['message']) }}</p>
        <div class="ld-foot">
          <div class="ld-sign"><b>{{ $l['name'] }}</b><span>{{ $l['title'] }}</span></div>
          <a href="{{ route('leadership') }}#{{ $role }}" class="link-sf">Read full message {!! icon('arrow-right', 15) !!}</a>
        </div>
      </div>
    </article>
  @endforeach
</section>

@once
@push('head')
<style>
.ld-tabs{display:flex;gap:4px;background:var(--soft);padding:4px;border-radius:var(--r-lg)}
.ld-tabs button{border:0;background:none;padding:9px 16px;min-height:42px;border-radius:var(--r);font-family:var(--font);font-weight:600;font-size:14.5px;color:var(--muted);white-space:nowrap}
.ld-tabs button:hover{color:var(--ink)}
.ld-tabs button[aria-selected=true]{background:#fff;color:var(--ink);box-shadow:0 1px 3px rgba(22,24,29,.12)}
.ld{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,8fr);gap:56px;align-items:center;border:1px solid var(--line);border-radius:var(--r-lg);padding:32px}
.ld[hidden]{display:none}
.ld-photo{margin:0;border-radius:var(--r-lg);overflow:hidden;aspect-ratio:4/5;background:var(--soft);max-width:360px}
.ld-photo img{width:100%;height:100%;object-fit:cover;display:block}
.ld-role{display:flex;align-items:center;gap:12px;font-size:clamp(16px,1.6vw,20px);font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:#15803d;line-height:1.2;margin-bottom:16px}
.ld-quote{position:relative;margin:0 0 18px;padding-left:22px;border-left:3px solid var(--red);font-family:var(--display);font-size:clamp(24px,2.4vw,32px);font-weight:600;line-height:1.2;color:var(--ink)}
.ld-text{color:#41464f;font-size:16px;max-width:64ch;margin:0 0 24px}
.ld-quote:lang(bn){line-height:1.45}
.ld-text:lang(bn){font-size:16.5px}
.ld-foot{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;border-top:1px solid var(--line);padding-top:18px}
.ld-sign b{display:block;font-family:var(--display);font-size:24px;font-weight:700;color:var(--ink);line-height:1.15}
.ld-sign span{display:block;margin-top:5px;font-size:17px;font-weight:700;color:var(--ink)}
@media(max-width:991.98px){
  .ld{grid-template-columns:minmax(0,1fr);gap:24px;padding:20px}
  .ld-photo{max-width:260px}
  .ld-sec .sf-head{flex-direction:column;align-items:stretch}
  .ld-tabs{overflow-x:auto;scrollbar-width:none}
}
@media(max-width:575.98px){
  .ld{padding:16px}
  .ld-photo{max-width:200px}
  .ld-tabs button{padding:8px 12px;font-size:13.5px;flex:1}
}
</style>
@endpush
@endonce
