@extends('front.landing-base')

@section('title', $page->title)

@push('pixel')
<script>
fbq('track', 'ViewContent', {
  content_ids: ['{{ $page->product_id }}'],
  content_name: @json($page->title),
  content_type: 'product',
  value: {{ (float) $page->price }},
  currency: 'BDT'
});
</script>
@endpush

@push('head')
<style>
.lp-hero{background:linear-gradient(135deg,#057a55,#0e9f6e);color:#fff;padding:3rem 1rem;text-align:center;border-radius:0 0 18px 18px}
.lp-hero h1{font-size:clamp(1.5rem,4vw,2.6rem);font-weight:700}
.lp-hero p{font-size:1.1rem;opacity:.92}
.lp-cta{background:#e02424;color:#fff;font-weight:700;font-size:1.15rem;border:0;border-radius:10px;padding:.85rem 2.2rem;display:inline-block}
.lp-cta:hover{background:#c81e1e;color:#fff}
.lp-feature{display:flex;align-items:flex-start;gap:.6rem;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:.8rem 1rem;margin-bottom:.6rem;font-weight:500}
.lp-price-box{background:#fff;border:2px dashed var(--vb-green);border-radius:12px;padding:1.2rem;text-align:center}
.lp-order-section{background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden}
.lp-order-section .head{background:var(--vb-green);color:#fff;font-weight:700;font-size:1.2rem;padding:1rem;text-align:center}
.lp-video{position:relative;padding-bottom:56.25%;height:0;border-radius:12px;overflow:hidden}
.lp-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
</style>
@endpush

@section('content')
<div class="lp-hero mb-4">
  <div class="container" style="max-width:900px">
    <h1>{{ $page->headline }}</h1>
    @if($page->sub_headline)<p class="mb-3">{{ $page->sub_headline }}</p>@endif
    <a href="#order" class="lp-cta">{{ $page->cta_text }}</a>
  </div>
</div>

<div class="container" style="max-width:900px">

  <div class="row g-4 align-items-center mb-4">
    <div class="col-md-6">
      <img src="{{ $page->product->image_url }}" alt="{{ $page->product->name }}" class="w-100 rounded-3 border">
    </div>
    <div class="col-md-6">
      <h2 class="fs-3 fw-bold">{{ $page->product->name }}</h2>
      <div class="lp-price-box my-3">
        @if($page->product->regular_price > $page->price)
          <span class="price-old fs-4 me-2">{{ bdt($page->product->regular_price) }}</span>
        @endif
        <span class="price-new fs-1">{{ bdt($page->price) }}</span>
        <div class="text-muted small mt-1">পণ্য হাতে পেয়ে টাকা দিন — ক্যাশ অন ডেলিভারি</div>
      </div>
      <a href="#order" class="lp-cta w-100 text-center">{{ $page->cta_text }}</a>
    </div>
  </div>

  @if($page->feature_list)
    <h3 class="section-title fs-5 mb-3">কেন এই পণ্যটি নিবেন?</h3>
    <div class="mb-4">
      @foreach($page->feature_list as $feature)
        <div class="lp-feature">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0e9f6e" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px"><path d="M5 12l5 5l10 -10"/></svg>
          {{ $feature }}
        </div>
      @endforeach
    </div>
  @endif

  @if($page->video_url)
    <div class="lp-video mb-4">
      <iframe src="{{ $page->video_url }}" title="Product video" allowfullscreen loading="lazy"></iframe>
    </div>
  @endif

  @if($page->content)
    <div class="bg-white border rounded-3 p-4 mb-4">{!! rich($page->content) !!}</div>
  @endif

  <div class="lp-order-section mb-4" id="order">
    <div class="head">অর্ডার করতে নিচের ফর্মটি পূরণ করুন</div>
    <div class="p-4">
      @if($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
      @endif
      <form action="{{ route('landing.order', $page->slug) }}" method="POST">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">আপনার নাম <span class="text-danger">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">মোবাইল নম্বর <span class="text-danger">*</span></label>
            <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="01XXXXXXXXX" required>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">সম্পূর্ণ ঠিকানা <span class="text-danger">*</span></label>
            <textarea name="address" rows="2" class="form-control" required>{{ old('address') }}</textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">পরিমাণ</label>
            <select name="qty" class="form-select" onchange="lpTotal()" id="lp-qty">
              @for($n = 1; $n <= 5; $n++)
                <option value="{{ $n }}">{{ $n }} টি</option>
              @endfor
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">ডেলিভারি এলাকা</label>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="delivery_area" value="inside" id="lp-in" checked onchange="lpTotal()">
              <label class="form-check-label" for="lp-in">ঢাকার ভিতরে — {{ bdt(setting('delivery_inside', 60)) }}</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="delivery_area" value="outside" id="lp-out" onchange="lpTotal()">
              <label class="form-check-label" for="lp-out">ঢাকার বাইরে — {{ bdt(setting('delivery_outside', 120)) }}</label>
            </div>
          </div>
          <div class="col-12">
            <div class="d-flex justify-content-between fs-5 border-top pt-3">
              <strong>সর্বমোট (ডেলিভারি চার্জসহ)</strong>
              <strong id="lp-total" class="text-success"></strong>
            </div>
          </div>
          <div class="col-12">
            <button class="lp-cta w-100" type="submit">{{ $page->cta_text }}</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="text-center text-muted mb-4">
    সরাসরি অর্ডার করতে কল করুন: <a href="tel:{{ setting('hotline') }}" class="fw-bold">{{ setting('hotline') }}</a>
  </div>
</div>

@push('scripts')
<script>
const LP_PRICE = {{ (float) $page->price }};
const LP_DELIVERY = { inside: {{ (float) setting('delivery_inside', 60) }}, outside: {{ (float) setting('delivery_outside', 120) }} };
function lpTotal(){
  const qty = parseInt(document.getElementById('lp-qty').value) || 1;
  const area = document.getElementById('lp-out').checked ? 'outside' : 'inside';
  document.getElementById('lp-total').textContent = '৳' + (LP_PRICE * qty + LP_DELIVERY[area]).toLocaleString();
}
lpTotal();
</script>
@endpush
@endsection
