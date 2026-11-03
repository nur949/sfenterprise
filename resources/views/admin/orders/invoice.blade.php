<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Invoice {{ $order->invoice_no }}</title>
<link rel="icon" type="image/png" href="{{ brand_favicon() }}">
@php
  $hotline = setting('hotline');
  $payNumber = setting('mobile_pay_number');
  $website = request()->getHost();

  // MRP per line: the paid unit price plus the product's markdown (regular price over selling price), so the
  // electrolyte charge already inside the paid price is kept. Lines without a markdown show no discount.
  $lines = $order->items->map(function ($item) {
      $markdown = $item->product && $item->product->regular_price > $item->product->price
          ? (float) $item->product->regular_price - (float) $item->product->price
          : 0;
      $mrp = (float) $item->price + $markdown;

      return [
          'name' => $item->product_name,
          'warranty' => $item->product?->warranty_months,
          'qty' => (int) $item->qty,
          'mrp' => $mrp,
          'discount' => $markdown > 0 ? round($markdown / $mrp * 100) : 0,
          'total' => (float) $item->total,
      ];
  });
  $mrpTotal = $lines->sum(fn ($l) => $l['mrp'] * $l['qty']);
  $itemDiscount = max(0, $mrpTotal - (float) $order->subtotal);
@endphp
<style>
:root{--ink:#111827;--muted:#4b5563;--line:#d1d5db;--soft:#f3f4f6;--accent:#ef4a23}
*{box-sizing:border-box}
body{margin:0;background:#e5e7eb;color:var(--ink);font:14px/1.5 'Segoe UI','Hind Siliguri','Nirmala UI',Arial,sans-serif}
.sheet{max-width:820px;margin:24px auto;background:#fff;padding:44px 48px}
.top{display:flex;justify-content:space-between;gap:24px;align-items:flex-start}
.logo{width:170px;height:auto;display:block;margin-bottom:10px}
.top h1{font-size:20px;margin:0 0 4px;font-weight:700}
.info{margin:0;font-size:13.5px;color:var(--ink)}
.info b{font-weight:600}
.meta{text-align:right}
.meta div{color:var(--muted);font-size:13.5px}
.meta .no{font-size:19px;font-weight:700;margin-bottom:6px;color:var(--ink)}
.parties{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px;margin:36px 0 28px}
.parties h2{font-size:15px;font-weight:700;margin:0 0 4px}
.parties p{margin:0;color:var(--muted);overflow-wrap:anywhere}
.parties .area{margin-top:6px;color:var(--ink)}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:560px}
th{text-align:left;font-weight:700;font-size:13.5px;background:var(--soft);padding:10px 8px}
td{padding:10px 8px;border-bottom:1px solid var(--line);color:var(--muted);vertical-align:top}
td.name{color:var(--ink)}
td.name small{display:block;color:var(--muted);font-size:12px}
.num{text-align:right;white-space:nowrap}
.c{text-align:center}
.bottom{display:flex;justify-content:space-between;gap:24px;margin-top:24px;align-items:flex-start}
.pay{flex:1 1 auto;font-size:13.5px;color:var(--muted)}
.pay b{color:var(--ink)}
.sum{min-width:300px;border-collapse:collapse}
.sum td{border:0;padding:4px 0;color:var(--ink);font-size:14.5px}
.sum td.num{padding-left:24px}
.sum .strong td{font-weight:700}
.sum .grand td{font-weight:700;font-size:16px;padding-top:12px;border-top:1px solid var(--line)}
.note{margin-top:40px;font-size:12.5px;color:var(--muted);text-align:center;line-height:1.7}
.actions{max-width:820px;margin:0 auto 24px;text-align:right}
.actions button{font:inherit;font-weight:600;padding:10px 18px;min-height:44px;border:0;border-radius:6px;background:var(--ink);color:#fff;cursor:pointer}
.actions button:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
@media(max-width:640px){
  .sheet{margin:0;padding:24px 16px}
  .top,.bottom{flex-direction:column}
  .meta{text-align:left}
  .parties{grid-template-columns:minmax(0,1fr);margin:24px 0 20px;gap:16px}
  .sum{min-width:0;width:100%}
  .actions{padding:0 16px;margin:16px auto}
}
@page{size:A4;margin:12mm}
@media print{
  body{background:#fff}
  .sheet{margin:0;padding:0;max-width:none}
  .table-wrap{overflow:visible}
  th{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  .actions{display:none}
}
</style>
</head>
<body>
<div class="sheet">
  <div class="top">
    <div>
      <img src="{{ brand_logo() }}" alt="{{ setting('site_name', 'SF Enterprise') }}" class="logo">
      <h1>Invoice</h1>
      @if($hotline)<p class="info"><b>Helpline:</b> {{ $hotline }}</p>@endif
      @if($payNumber)<p class="info"><b>bKash/Nagad Payment:</b> {{ $payNumber }}</p>@endif
      @if(setting('email'))<p class="info">{{ setting('email') }}</p>@endif
      <p class="info">{{ $website }}</p>
    </div>
    <div class="meta">
      <div class="no">Order #{{ $order->invoice_no }}</div>
      <div>Status: {{ ucfirst($order->status) }}</div>
      <div>Invoice Date: {{ $order->created_at->timezone('Asia/Dhaka')->format('F j, Y, g:i A') }}</div>
    </div>
  </div>

  <div class="parties">
    <div>
      <h2>Customer</h2>
      <p>{{ $order->name }}</p>
      <p>{{ $order->phone }}</p>
    </div>
    <div>
      <h2>Delivery Address</h2>
      <p>{{ $order->address }}</p>
      @if($order->delivery_area)<p class="area">{{ $order->delivery_area === 'inside' ? 'Inside Dhaka' : 'Outside Dhaka' }}</p>@endif
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Product</th><th class="c">Qty</th><th>Unit</th><th class="num">Price</th><th class="c">Discount</th><th class="num">Total</th></tr>
      </thead>
      <tbody>
        @foreach($lines as $line)
          <tr>
            <td class="name">{{ $line['name'] }}@if($line['warranty'])<small>Warranty {{ $line['warranty'] }} months</small>@endif</td>
            <td class="c">{{ $line['qty'] }}</td>
            <td>Piece</td>
            <td class="num">{{ bdt($line['mrp']) }}</td>
            <td class="c">{{ $line['discount'] ? $line['discount'].'%' : '-' }}</td>
            <td class="num">{{ bdt($line['total']) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="bottom">
    <div class="pay">
      Payment: <b>{{ $order->payment_method === 'bank' ? 'Online bank transfer' : 'Cash on delivery' }}</b>
      @if($order->payment_reference)<br>Reference: {{ $order->payment_reference }}@endif
      @if($order->coupon_code)<br>Coupon: {{ $order->coupon_code }}@endif
    </div>
    <table class="sum">
      <tr><td>MRP Total</td><td class="num">{{ bdt($mrpTotal) }}</td></tr>
      @if($itemDiscount > 0)<tr><td>Discount Applied</td><td class="num">- {{ bdt($itemDiscount) }}</td></tr>@endif
      <tr class="strong"><td>Subtotal</td><td class="num">{{ bdt($order->subtotal) }}</td></tr>
      @if($order->discount > 0)<tr><td>Coupon Discount</td><td class="num">- {{ bdt($order->discount) }}</td></tr>@endif
      <tr><td>Delivery Fee</td><td class="num">{{ bdt($order->delivery_charge) }}</td></tr>
      <tr class="grand"><td>Total Receivable</td><td class="num">{{ bdt($order->total) }}</td></tr>
    </table>
  </div>

  <p class="note" lang="bn">ডেলিভারি ম্যানের সামনে ব্যাটারি চেক করে বুঝে নিন। ওয়ারেন্টি দাবির জন্য এই ইনভয়েসটি সংরক্ষণ করুন।</p>
</div>
<div class="actions"><button type="button" onclick="window.print()">Print invoice</button></div>
</body>
</html>
