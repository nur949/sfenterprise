@extends('front.layout')

@section('title', 'অর্ডার ট্র্যাক')

@php
  $labels = ['pending' => 'পেন্ডিং', 'confirmed' => 'কনফার্মড', 'processing' => 'প্রসেসিং', 'shipped' => 'শিপড', 'delivered' => 'ডেলিভারড', 'cancelled' => 'বাতিল'];
  $tones = ['pending' => ['#fff4e0', '#a15c07'], 'confirmed' => ['#e8f1fb', '#1d5fa8'], 'processing' => ['#e8f1fb', '#1d5fa8'], 'shipped' => ['#efeff1', '#3a3f48'], 'delivered' => ['#eaf6ee', '#157a3c'], 'cancelled' => ['#fdeeee', '#b3141a']];
@endphp

@push('head')
<style>
.tr-wrap{max-width:820px;margin:0 auto;padding-top:28px}
.tr-wrap h1{font-size:40px;font-weight:700;color:var(--ink);margin:0 0 6px}
.tr-wrap .lead{color:var(--muted);font-size:16px;margin-bottom:20px}
.tr-form{display:flex;gap:10px}
.tr-form .form-control{flex:1;min-width:0}
.tr-card{border:1px solid var(--line);border-radius:var(--r-lg);padding:20px;margin-top:16px}
.tr-card .hd{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;padding-bottom:14px;border-bottom:1px solid var(--line)}
.tr-card .inv{font-family:var(--display);font-size:22px;font-weight:600;color:var(--ink)}
.tr-card .when{color:var(--muted);font-size:14px}
.tr-status{font-size:13.5px;font-weight:600;padding:6px 10px;border-radius:4px}
.tr-card ul{list-style:none;padding:0;margin:12px 0}
.tr-card li{display:flex;justify-content:space-between;gap:12px;padding:6px 0;font-size:15px}
.tr-card li span:last-child{white-space:nowrap}
.tr-card .tot{display:flex;justify-content:space-between;padding-top:12px;border-top:1px solid var(--line);font-weight:700;color:var(--ink)}
.tr-none{margin-top:16px;background:var(--soft);border-radius:var(--r-lg);padding:18px;color:var(--ink-3)}
@media(max-width:575.98px){
  .tr-wrap h1{font-size:32px}
  .tr-form{flex-direction:column}
}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <div class="tr-wrap" x-data="track">
    <h1>অর্ডার ট্র্যাক করুন</h1>
    <p class="lead">ইনভয়েস নম্বর অথবা অর্ডারের মোবাইল নম্বর দিন।</p>

    <form method="GET" action="{{ route('track') }}" class="tr-form" role="search" @submit.prevent="search" :aria-busy="busyAttr">
      <label for="trQ" class="visually-hidden">ইনভয়েস অথবা মোবাইল নম্বর</label>
      <input type="text" name="q" id="trQ" value="{{ $q }}" class="form-control" placeholder="যেমন 01XXXXXXXXX" required>
      <button class="btn-sf dark">খুঁজুন</button>
    </form>

    <div id="trResults" aria-live="polite">
    @if($orders !== null)
      @forelse($orders as $order)
        @php [$bg, $fg] = $tones[$order->status] ?? ['#efeff1', '#3a3f48']; @endphp
        <div class="tr-card">
          <div class="hd">
            <div>
              <div class="inv">{{ $order->invoice_no }}</div>
              <div class="when">{{ $order->created_at->format('d M Y, h:i A') }}</div>
            </div>
            <span class="tr-status" style="background:{{ $bg }};color:{{ $fg }}">{{ $labels[$order->status] ?? $order->status }}</span>
          </div>
          <ul>
            @foreach($order->items as $item)
              <li><span>{{ $item->product_name }} x {{ $item->qty }}</span><span>{{ bdt($item->total) }}</span></li>
            @endforeach
          </ul>
          <div class="tot"><span>সর্বমোট</span><span>{{ bdt($order->total) }}</span></div>
        </div>
      @empty
        <div class="tr-none" role="status">কোনো অর্ডার পাওয়া যায়নি। ইনভয়েস বা মোবাইল নম্বর চেক করে আবার চেষ্টা করুন।</div>
      @endforelse
    @endif
    </div>
  </div>
</div>
@endsection
