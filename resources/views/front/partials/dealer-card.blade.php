{{-- One dealer card. Needs $dealer and the $wa closure from front/dealers.blade.php. --}}
@php
  $waLink = $wa($dealer->phone);
  $buttons = 1 + ($dealer->phone ? 1 : 0) + ($waLink ? 1 : 0);
@endphp
<article class="dl-card">
  <div class="top">
    <span class="loc">{{ $dealer->placeLabel() }}</span>
    <h2>{{ $dealer->shop_name }}</h2>
    @if($dealer->contact_name)<div class="who">{{ $dealer->contact_name }}</div>@endif
  </div>
  <dl>
    <dt>{!! icon('map-pin', 16) !!}<span class="visually-hidden">Address</span></dt>
    <dd>{{ $dealer->address }}</dd>
    @if($dealer->phone)
      <dt>{!! icon('phone-call', 16) !!}<span class="visually-hidden">Mobile</span></dt>
      <dd>
        <a href="{{ $dealer->telLink() }}">{{ $dealer->phone }}</a>
        @if($dealer->phone_alt), <a href="{{ $dealer->telLink($dealer->phone_alt) }}">{{ $dealer->phone_alt }}</a>@endif
      </dd>
    @endif
    @if($dealer->brands)
      <dt>{!! icon('battery', 16) !!}<span class="visually-hidden">Brands</span></dt>
      <dd>{{ $dealer->brands }}</dd>
    @endif
  </dl>
  <div class="acts {{ [1 => 'one', 2 => 'two', 3 => ''][$buttons] }}">
    @if($dealer->phone)<a href="{{ $dealer->telLink() }}" class="call">{!! icon('phone-call', 15) !!} Call</a>@endif
    @if($waLink)<a href="{{ $waLink }}" target="_blank" rel="noopener">WhatsApp</a>@endif
    <a href="{{ $dealer->mapLink() }}" target="_blank" rel="noopener">{!! icon('map-pin', 15) !!} Directions</a>
  </div>
</article>
