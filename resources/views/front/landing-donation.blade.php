@extends('front.landing-base')

@section('title', $page->title)

@push('pixel')
<script>
fbq('track', 'ViewContent', {
  content_name: @json($page->title),
  content_category: 'donation',
  currency: 'BDT'
});
</script>
@endpush

@push('head')
<style>
:root{--dn-green:#0d7a43;--dn-green-dark:#075c31;--dn-green-deep:#0b3d24}
body{background:#fff}
.dn-hero{position:relative;background:linear-gradient(rgba(7,50,30,.88),rgba(7,50,30,.88)),linear-gradient(135deg,#0d7a43,#0b3d24);padding:4.5rem 1rem;text-align:center}
.dn-hero h1{color:#fff;font-size:clamp(1.6rem,4vw,2.4rem);font-weight:700;margin:0}
.dn-quote{background:#f1f5f3;border-radius:14px;padding:1.6rem;text-align:center;font-weight:600;font-size:1.05rem;color:#1f2937}
.dn-expense{background:#f1f5f3;border-radius:14px;padding:1.5rem}
.dn-expense h3{font-size:1.1rem;font-weight:700;margin-bottom:1rem}
.dn-expense li{display:flex;align-items:flex-start;gap:.55rem;margin-bottom:.6rem;font-weight:500}
.dn-check{flex-shrink:0;width:20px;height:20px;border-radius:50%;background:var(--dn-green);display:inline-flex;align-items:center;justify-content:center;margin-top:2px}
.dn-card{border:1px solid #e5e7eb;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 8px 24px rgba(0,0,0,.06)}
.dn-card-head{background:var(--dn-green);color:#fff;padding:1.3rem 1.4rem}
.dn-card-head h2{font-size:1.25rem;font-weight:700;margin-bottom:.4rem}
.dn-card-head p{margin:0;font-size:.92rem;opacity:.93}
.dn-hotline{padding: .9rem 1.4rem;border-bottom:1px solid #e5e7eb;font-weight:600}
.amount-btn{border:1.5px solid #d1d5db;background:#fff;border-radius:10px;padding:.65rem .3rem;font-weight:700;font-size:.98rem;width:100%;transition:.12s;color:#1f2937}
.amount-btn:hover{border-color:var(--dn-green)}
.amount-btn.active{border-color:var(--dn-green);background:var(--dn-green);color:#fff}
.dn-label{font-weight:600;font-size:.92rem;margin-bottom:.35rem;display:block}
.dn-input{background:#f3f4f6;border:1px solid #e5e7eb;border-radius:8px;width:100%;padding:.7rem .9rem;font-family:inherit}
.dn-input:focus{outline:none;border-color:var(--dn-green);background:#fff;box-shadow:0 0 0 3px rgba(13,122,67,.12)}
.dn-pay{border:1px solid #e5e7eb;border-radius:10px;padding:.8rem 1rem;display:flex;align-items:center;gap:.6rem;font-weight:600;color:#166534;background:#f0fdf4}
.dn-donate-btn{background:var(--dn-green);color:#fff;font-weight:700;font-size:1.1rem;border:0;border-radius:10px;width:100%;padding:.9rem}
.dn-donate-btn:hover{background:var(--dn-green-dark);color:#fff}
.dn-bar{height:10px;background:rgba(255,255,255,.25);border-radius:6px;overflow:hidden;margin-top:.8rem}
.dn-bar span{display:block;height:100%;background:#fbbf24;border-radius:6px}
.dn-bank{border:1px solid #e5e7eb;border-radius:16px;padding:1.4rem;background:#fff}
.dn-bank .row-line{display:flex;gap:1rem;padding:.3rem 0}
.dn-bank .row-line .k{width:140px;color:#6b7280;flex-shrink:0}
.dn-sticky{position:sticky;top:1rem}
.lp-video{position:relative;padding-bottom:56.25%;height:0;border-radius:14px;overflow:hidden;background:#000}
.lp-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.dn-terms{font-size:.82rem;color:#6b7280;text-align:center;margin-top:.7rem}
</style>
@endpush

@section('content')
<div class="dn-hero mb-4">
  <h1>{{ $page->headline }}</h1>
</div>

<div class="container mb-4" style="max-width:1140px">
  <div class="row g-4">

    <div class="col-lg-7 order-2 order-lg-1">
      @if($page->video_url)
        <div class="lp-video mb-4">
          <iframe src="{{ $page->video_url }}" title="Video" allowfullscreen loading="lazy"></iframe>
        </div>
      @elseif($page->product && $page->product->image)
        <img src="{{ $page->product->image_url }}" alt="" class="w-100 rounded-4 border mb-4">
      @endif

      @if($page->sub_headline)
        <div class="dn-quote mb-4">{{ $page->sub_headline }}</div>
      @endif

      @if($page->content)
        <div class="mb-4" style="line-height:1.9">{!! rich($page->content) !!}</div>
      @endif

      @if($page->feature_list)
        <div class="dn-expense mb-4">
          <h3>ব্যয়ের খাত</h3>
          <ul class="list-unstyled mb-0">
            @foreach($page->feature_list as $feature)
              <li>
                <span class="dn-check">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                </span>
                {{ $feature }}
              </li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>

    <div class="col-lg-5 order-1 order-lg-2">
      <div class="dn-sticky">
        <div class="dn-card mb-3">
          <div class="dn-card-head">
            <h2>{{ $page->title }}</h2>
            <p>প্রতিটি দুর্যোগে অসহায় মানুষের পাশে দাঁড়াতে আপনিও আমাদের সঙ্গী হতে পারেন।</p>
            @if($page->goal_amount)
              <div class="d-flex justify-content-between mt-3" style="font-size:.9rem">
                <span>সংগৃহীত: <strong>{{ bdt($page->raised_amount) }}</strong></span>
                <span>লক্ষ্যমাত্রা: <strong>{{ bdt($page->goal_amount) }}</strong></span>
              </div>
              <div class="dn-bar"><span style="width:{{ $page->raised_percent }}%"></span></div>
              <div class="text-end mt-1" style="font-size:.8rem;opacity:.9">{{ $page->raised_percent }}% — {{ number_format($page->donor_count) }} জন দাতা</div>
            @endif
          </div>

          <div class="dn-hotline">
            হটলাইন/WhatsApp: <a href="tel:{{ setting('hotline') }}" style="color:var(--dn-green-dark)">{{ setting('hotline') }}</a>
          </div>

          <div class="p-3 p-md-4">
            @if($errors->any())
              <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('landing.donate', $page->slug) }}" method="POST">
              @csrf
              <div class="row g-2 mb-3">
                @foreach($page->preset_list as $preset)
                  <div class="col-4">
                    <button type="button" class="amount-btn" onclick="pickAmount(this, {{ $preset }})">৳ {{ number_format($preset) }}</button>
                  </div>
                @endforeach
                <div class="col-4">
                  <button type="button" class="amount-btn" onclick="customAmount(this)">যে কোনো পরিমাণ</button>
                </div>
              </div>

              <label class="dn-label">পরিমাণ <span class="text-danger">*</span></label>
              <div class="input-group mb-3">
                <span class="input-group-text">৳</span>
                <input type="number" name="amount" id="dn-amount" min="10" class="dn-input form-control" value="{{ old('amount') }}" required>
              </div>

              <label class="dn-label">আপনার নাম <span class="text-danger">*</span></label>
              <input type="text" name="name" class="dn-input mb-3" placeholder="লিখুন" value="{{ old('name') }}" required>

              <label class="dn-label">মোবাইল নম্বর <span class="text-danger">*</span></label>
              <input type="tel" name="phone" class="dn-input mb-3" placeholder="লিখুন" value="{{ old('phone') }}" required>

              <label class="dn-label">ঠিকানা <span class="text-muted fw-normal">(ঐচ্ছিক)</span></label>
              <input type="text" name="address" class="dn-input mb-3" placeholder="জেলা, থানা, গ্রাম বা এলাকা" value="{{ old('address') }}">

              <label class="dn-label">পেমেন্ট মেথড <span class="text-danger">*</span></label>
              <div class="dn-pay mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg>
                ফর্ম জমার পর আমাদের প্রতিনিধি কল করে পেমেন্ট সম্পন্ন করবেন
              </div>

              <button class="dn-donate-btn" type="submit">{{ $page->cta_text }}</button>
              <div class="dn-terms">"{{ $page->cta_text }}" ক্লিক করে আপনি আমাদের শর্তাবলীর সাথে সম্মত হচ্ছেন।</div>
            </form>
          </div>
        </div>

        <div class="dn-bank">
          <div class="row-line"><span class="k">প্রতিষ্ঠান:</span><strong>{{ setting('site_name') }}</strong></div>
          <div class="row-line"><span class="k">হটলাইন:</span><a href="tel:{{ setting('hotline') }}">{{ setting('hotline') }}</a></div>
          <div class="row-line"><span class="k">WhatsApp:</span><a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener">{{ setting('whatsapp') }}</a></div>
          <div class="row-line"><span class="k">ঠিকানা:</span><span>{{ setting('address') }}</span></div>
        </div>
      </div>
    </div>

  </div>
</div>

@push('scripts')
<script>
function pickAmount(btn, amount){
  document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const input = document.getElementById('dn-amount');
  input.value = amount;
}
function customAmount(btn){
  document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const input = document.getElementById('dn-amount');
  input.value = '';
  input.focus();
}
</script>
@endpush
@endsection
