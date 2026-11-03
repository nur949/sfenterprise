{{--
  One section per battery use: a real picture of the vehicle or place on the left, products on the right.
  Brand tabs appear when a category holds more than one brand. Param: $useTabs (categories with ->showcase).
--}}
@php
  $blurbs = [
      'ips-inverter-battery' => 'HPD and PTB series for IPS and UPS: backup for fans, lights, TV and the fridge.',
      'car-jeep-battery' => 'PC series (NS60L, NS70, NX120-7) for private cars, Noah, jeeps and Pajero.',
      'solar-battery' => 'Solar series for solar inverters and solar home systems, from 30Ah to 130Ah.',
      'easy-bike-battery' => 'Nexcell batteries for easy bikes and Mishuk.',
      'auto-rickshaw-battery' => 'Powder batteries for rickshaws, paddle vans and Mishuk.',
      'van-auto-rickshaw-battery' => 'Powder batteries for rickshaws, paddle vans and Mishuk.',
      'heavy-vehicle-battery' => 'PSB series for buses, trucks, pickups, lorries and boats.',
  ];
  // Wikimedia Commons photos used in the seeded panels; shown as text since the -v3 crops leave the drawn credit out.
  $credits = [
      'auto-rickshaw-battery' => 'Photo: Adnan Islam, CC BY 2.0',
      'ips-inverter-battery' => 'Photo: PattayaPatrol, CC BY-SA 4.0',
      'car-jeep-battery' => 'Photo: Dinkun Chen, CC BY-SA 4.0',
      'solar-battery' => 'Photo: HokuroN, CC BY-SA 4.0',
  ];
@endphp

@foreach($useTabs as $cat)
  @php
    $seeded = "images/sf/use/{$cat->slug}-v2.jpg";
    $cropped = "images/sf/use/{$cat->slug}-v3.jpg";
    $own = $cat->image && $cat->image !== $seeded;
    $picPath = $own ? $cat->image : (is_file(public_path($cropped)) ? $cropped : $cat->image);
    $pic = $picPath && is_file(public_path($picPath)) ? asset($picPath) : $cat->showcase->first()->image_url;
    $credit = $own ? null : ($credits[$cat->slug] ?? null);
    $groups = $cat->showcase->groupBy(fn ($p) => $p->brand ?: 'Other');
    $tabs = $groups->count() > 1 ? collect(['All' => $cat->showcase])->merge($groups) : collect(['All' => $cat->showcase]);
    $sid = 'us-'.$cat->slug;
  @endphp
  <section class="container-xl container sf-sec us" x-data="tabset" aria-labelledby="{{ $sid }}-h">
    <div class="us-box">
      <a href="{{ route('category', $cat->slug) }}" class="us-left" aria-label="All {{ $cat->name }}">
        <img src="{{ $pic }}" alt="" width="600" height="900" loading="lazy">
        @if($credit)<small class="us-credit">{{ $credit }}, Wikimedia Commons</small>@endif
        <span class="us-label">{!! icon($cat->icon_key, 20) !!} {{ $cat->name }}</span>
      </a>

      <div class="us-right">
        <div class="us-head">
          <div>
            <h2 id="{{ $sid }}-h">{{ $cat->name }}</h2>
            <p>{{ $blurbs[$cat->slug] ?? 'Batteries matched to this use, with capacity and warranty shown.' }}</p>
          </div>
          <div class="us-tools">
          @if($tabs->count() > 1)
            <div class="us-tabs" role="tablist" aria-label="Brand" @keydown="onKey">
              @foreach($tabs as $label => $items)
                <button type="button" role="tab" id="{{ $sid }}-t{{ $loop->index }}" data-i="{{ $loop->index }}" @click="select" aria-controls="{{ $sid }}-p{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}">{{ $label }}</button>
              @endforeach
            </div>
          @endif
            <a href="{{ route('category', $cat->slug) }}" class="link-sf">View all {!! icon('arrow-right', 15) !!}</a>
          </div>
        </div>

        @foreach($tabs as $label => $items)
          <div class="us-rail" id="{{ $sid }}-p{{ $loop->index }}" @if($tabs->count() > 1) role="tabpanel" aria-labelledby="{{ $sid }}-t{{ $loop->index }}" @endif data-panel="{{ $loop->index }}" @unless($loop->first) hidden @endunless x-data="rail" @sf:tabchange.window="update">
            <button type="button" class="us-nav prev" @click="prev" :disabled="atStart" aria-label="Scroll back">{!! icon('chevron-left', 20) !!}</button>
            @include('front.partials.product-carousel', ['products' => $items, 'id' => $sid.'-r'.$loop->index, 'label' => $cat->name.' '.$label])
            <button type="button" class="us-nav next" @click="next" :disabled="atEnd" aria-label="Scroll forward">{!! icon('chevron-right', 20) !!}</button>
          </div>
        @endforeach

      </div>
    </div>
  </section>
@endforeach

@once
@push('head')
<style>
.us-box{display:grid;grid-template-columns:minmax(0,360px) minmax(0,1fr);gap:20px;align-items:stretch}
.us-left{position:relative;display:block;border-radius:var(--r-lg);overflow:hidden;background:var(--page)}
.us-left img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;transition:transform .5s ease}
.us-left:hover img{transform:scale(1.03)}
.us-label{position:absolute;left:14px;right:14px;bottom:14px;display:flex;align-items:center;justify-content:center;gap:.5rem;min-height:46px;padding:0 14px;border-radius:var(--r);background:var(--accent);color:#fff;font-weight:600;font-size:15px;letter-spacing:.3px;text-transform:uppercase;text-align:center;line-height:1.15}
.us-left:hover .us-label{background:var(--accent-2)}
.us-credit{position:absolute;top:8px;left:8px;max-width:calc(100% - 16px);padding:2px 6px;border-radius:4px;background:rgba(0,0,0,.45);color:rgba(255,255,255,.85);font-size:10.5px;line-height:1.4}
.us-right{min-width:0;border-radius:var(--r-lg);padding:20px;background:#fff;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.us-head{display:flex;align-items:center;justify-content:space-between;gap:12px 20px;flex-wrap:wrap;margin-bottom:16px}
.us-head h2{font-size:20px;font-weight:700;line-height:1.2;color:var(--text);margin:0}
.us-head p{margin:2px 0 0;color:var(--muted);font-size:14px}
.us-tools{display:flex;align-items:center;gap:14px;flex-wrap:wrap;max-width:100%}
.us-tabs{display:flex;gap:6px;overflow-x:auto;scrollbar-width:none;max-width:100%}
.us-tabs::-webkit-scrollbar{display:none}
.us-tabs button{flex:0 0 auto;min-height:38px;padding:0 14px;border:1px solid var(--line-2);border-radius:var(--r);background:#fff;font-family:var(--font);font-weight:600;font-size:13.5px;color:var(--ink-3);white-space:nowrap;transition:.15s}
.us-tabs button:hover{border-color:var(--second);color:var(--second)}
.us-tabs button[aria-selected=true]{background:var(--second);border-color:var(--second);color:#fff}
.us-rail{position:relative}
.us-rail[hidden]{display:none}
.us-rail .rail{grid-auto-columns:calc((100% - 2 * 16px) / 3);gap:16px}
.us-right .pc{box-shadow:none;border:1px solid var(--line)}
.us-right .pc:hover{box-shadow:0 6px 18px rgba(16,24,40,.1)}
.us-nav{position:absolute;top:38%;z-index:4;width:40px;height:40px;border-radius:50%;border:1px solid var(--line-2);background:#fff;color:var(--text);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(8,22,33,.12);transition:.15s}
.us-nav:hover{background:var(--second);border-color:var(--second);color:#fff}
.us-nav.prev{left:-12px}.us-nav.next{right:-12px}
.us-nav:disabled{display:none}
@media(max-width:1199.98px){
  .us-box{grid-template-columns:minmax(0,260px) minmax(0,1fr)}
  .us-rail .rail{grid-auto-columns:calc((100% - 2 * 12px) / 3);gap:12px}
  .us-right .pc-body{padding:14px}
  .us-label{font-size:13px;letter-spacing:0}
}
@media(max-width:991.98px){
  .us-box{grid-template-columns:minmax(0,1fr);gap:12px}
  .us-left{aspect-ratio:16/9}
}
@media(max-width:575.98px){
  .us-left{aspect-ratio:3/2}
  .us-right{padding:14px 12px}
  .us-head h2{font-size:18px}
  .us-rail .rail{grid-auto-columns:calc((100% - 12px) / 2.1);gap:12px}
  .us-nav{display:none}
  .us-label{font-size:14px;min-height:42px;left:10px;right:10px;bottom:10px}
}
</style>
@endpush
@endonce
