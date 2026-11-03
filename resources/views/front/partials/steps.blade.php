{{-- Checkout progress: Shipping, Payment, Confirmation. $step is 1 to 3; reached steps are filled. --}}
@php
  $steps = [
      1 => ['Shipping', '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>'],
      2 => ['Payment', '<rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/>'],
      3 => ['Confirmation', '<path d="M21 8v13H3V8"/><path d="M1 3h22v5H1z"/><path d="M10 12h4"/>'],
  ];
  $check = '<path d="M20 6 9 17l-5-5"/>';
@endphp
<ol class="sf-steps" aria-label="Checkout progress">
  @foreach($steps as $n => [$label, $svg])
    <li class="{{ $n <= $step ? 'on' : '' }}" @if($n === $step) aria-current="step" @endif>
      <span class="c"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $step === 3 || $n < $step ? $check : $svg !!}</svg></span>
      <span class="l">{{ $label }}</span>
    </li>
  @endforeach
</ol>
<style>
.sf-steps{list-style:none;display:grid;grid-template-columns:repeat(3,minmax(0,140px));justify-content:center;padding:0;margin:8px 0 20px}
.sf-steps li{position:relative;display:flex;flex-direction:column;align-items:center;gap:6px;font-size:14px;color:var(--text);text-align:center}
.sf-steps li+li:before{content:"";position:absolute;top:14px;right:50%;width:100%;height:4px;background:#fff;z-index:0}
.sf-steps li.on+li.on:before{background:var(--second)}
.sf-steps .c{position:relative;z-index:1;width:32px;height:32px;border-radius:50%;background:#fff;color:var(--text);display:flex;align-items:center;justify-content:center}
.sf-steps li.on .c{background:var(--second);color:#fff}
</style>
