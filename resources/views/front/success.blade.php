@extends('front.layout')

@section('title', 'অর্ডার সফল')

@push('pixel')
<script>
// event_id matches the server-side CAPI event so Facebook deduplicates them.
fbq('track', 'Purchase', {
  content_ids: @json($order->items->pluck('product_id')->filter()->map(fn ($id) => (string) $id)->values()),
  content_type: 'product',
  num_items: {{ (int) $order->items->sum('qty') }},
  value: {{ (float) $order->total }},
  currency: 'BDT',
  order_id: '{{ $order->invoice_no }}'
}, {eventID: 'order-{{ $order->invoice_no }}'});
</script>
@endpush

@push('head')
<style>
.ok-wrap{max-width:820px;margin:0 auto}
.ok-head{display:flex;gap:18px;align-items:flex-start;padding:8px 0 28px;border-bottom:1px solid var(--line)}
.ok-head .ic{width:56px;height:56px;border-radius:50%;background:var(--ok-soft);color:var(--ok);display:flex;align-items:center;justify-content:center;flex:0 0 auto}
.ok-head h1{font-size:36px;font-weight:700;color:var(--ink);margin:0 0 6px}
.ok-head p{color:var(--muted);margin:0;max-width:60ch}
.ok-meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px;padding:24px 0;border-bottom:1px solid var(--line)}
.ok-meta h2{font-family:var(--font);font-size:13px;font-weight:600;letter-spacing:.6px;text-transform:uppercase;color:var(--muted);margin:0 0 8px}
.ok-meta div{line-height:1.7}
.ok-meta .addr{color:var(--muted)}
.ok-table{width:100%;font-size:15px;margin-top:8px}
.ok-table th{font-weight:500;color:var(--muted);font-size:13.5px;padding:12px 0;border-bottom:1px solid var(--line)}
.ok-table td{padding:14px 0;border-bottom:1px solid var(--line);vertical-align:top}
.ok-table .r{text-align:right;white-space:nowrap}
.ok-table tfoot td{border-bottom:0;padding:6px 0;color:#41464f}
.ok-table tfoot tr:first-child td{padding-top:16px}
.ok-table tfoot .tot td{font-weight:700;color:var(--ink);font-size:18px;padding-top:12px;border-top:1px solid var(--line)}
.ok-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:28px}
@media(max-width:575.98px){
  .ok-head{flex-direction:column;gap:12px}
  .ok-head h1{font-size:28px}
  .ok-meta{grid-template-columns:minmax(0,1fr);gap:18px}
  .ok-table .qty{display:none}
  .ok-actions .btn-sf{flex:1 1 100%}
}
</style>
@endpush

@section('content')
<div class="container-xl container">
  @include('front.partials.steps', ['step' => 3])
  <div class="ok-wrap">
    <div class="ok-head">
      <span class="ic">{!! icon('check', 28) !!}</span>
      <div>
        <h1>অর্ডার সফল হয়েছে</h1>
        <p>আপনার অর্ডারটি আমাদের কাছে পৌঁছেছে। কিছুক্ষণের মধ্যে আমাদের একজন প্রতিনিধি আপনার নাম্বারে কল করে অর্ডার কনফার্ম করবেন।</p>
      </div>
    </div>

    <div class="ok-meta">
      <div>
        <h2>ডেলিভারি তথ্য</h2>
        <div>{{ $order->name }}</div>
        <div>{{ $order->phone }}</div>
        <div class="addr text-break">{{ $order->address }}</div>
      </div>
      <div>
        <h2>অর্ডার</h2>
        <div>ইনভয়েস: <b>{{ $order->invoice_no }}</b></div>
        <div>তারিখ: {{ $order->created_at->format('d M Y, h:i A') }}</div>
        <div>পেমেন্ট: ক্যাশ অন ডেলিভারি</div>
      </div>
    </div>

    <table class="ok-table">
      <thead><tr><th scope="col">পণ্য</th><th scope="col" class="qty">দাম</th><th scope="col" class="r">পরিমাণ</th><th scope="col" class="r">মোট</th></tr></thead>
      <tbody>
        @foreach($order->items as $item)
          <tr>
            <td>{{ $item->product_name }}</td>
            <td class="qty">{{ bdt($item->price) }}</td>
            <td class="r">{{ $item->qty }}</td>
            <td class="r">{{ bdt($item->total) }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr><td colspan="3">সাবটোটাল</td><td class="r">{{ bdt($order->subtotal) }}</td></tr>
        <tr><td colspan="3">ডেলিভারি চার্জ</td><td class="r">{{ bdt($order->delivery_charge) }}</td></tr>
        @if($order->discount > 0)
          <tr style="color:var(--ok)"><td colspan="3">ডিসকাউন্ট</td><td class="r">-{{ bdt($order->discount) }}</td></tr>
        @endif
        <tr class="tot"><td colspan="3">সর্বমোট</td><td class="r">{{ bdt($order->total) }}</td></tr>
      </tfoot>
    </table>

    <div class="ok-actions">
      <a href="{{ route('track') }}?q={{ $order->invoice_no }}" class="btn-sf dark">অর্ডার ট্র্যাক করুন</a>
      <a href="{{ route('home') }}" class="btn-sf ghost">আরও কেনাকাটা করুন</a>
    </div>
  </div>
</div>
@endsection
