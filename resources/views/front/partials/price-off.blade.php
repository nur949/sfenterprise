{{-- Shown in place of the price and buy buttons while the admin has prices switched off. --}}
@php
  $askLine = trim(explode(',', (string) setting('hotline'))[0] ?? '');
  $askWa = setting('whatsapp');
@endphp
<div class="price-off" role="note">
  @if(dealers_enabled())
    <p class="price-off-h" lang="bn">দাম ও অর্ডারের জন্য নিকটস্থ ডিলারের সাথে যোগাযোগ করুন</p>
    <p class="price-off-s" lang="bn">আপনার এলাকার দোকানে এই ব্যাটারির দাম ও স্টক জেনে নিন, অথবা আমাদের ফোন করুন।</p>
  @else
    <p class="price-off-h" lang="bn">দাম ও অর্ডারের জন্য আমাদের ফোন করুন</p>
    <p class="price-off-s" lang="bn">এই ব্যাটারির দাম ও স্টক জানতে হটলাইন বা হোয়াটসঅ্যাপে যোগাযোগ করুন।</p>
  @endif
  <div class="price-off-acts">
    @if(dealers_enabled())<a href="{{ route('dealers') }}" class="btn-sf blue">{!! icon('map-pin', 17) !!} <span lang="bn">নিকটস্থ ডিলার খুঁজুন</span></a>@endif
    @if($askLine)<a href="tel:{{ preg_replace('/[^\d+]/', '', $askLine) }}" class="btn-sf soft">{!! icon('phone-call', 17) !!} Call {{ $askLine }}</a>@endif
    @if($askWa)<a href="https://wa.me/{{ $askWa }}" target="_blank" rel="noopener" class="btn-sf soft">WhatsApp</a>@endif
  </div>
</div>
