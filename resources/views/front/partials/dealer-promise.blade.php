{{-- SF Enterprise's promise to its dealers: the company's core message, from the client's poster. --}}
@php
  $promiseHotline = trim(explode(',', (string) setting('hotline'))[0] ?? '') ?: '01865-016801';
  $promises = [
      ['shield', 'green', 'ডিলারশিপ সুরক্ষা', 'একজন ডিলার যখন অনেক কষ্টে নিজের টেরিটরিতে নতুন একটি প্রোডাক্টের মার্কেট তৈরি করেন, তখন অন্য কাউকে সেখানে ডিলারশিপ দেওয়া হলে তাঁর পরিশ্রম ব্যাহত হয়। আমরা দৃঢ়ভাবে অঙ্গীকার করছি, আমরা কখনোই এই কাজ করব না। আপনার কষ্টার্জিত মার্কেট থাকবে সম্পূর্ণ সুরক্ষিত।'],
      ['clock', 'blue', 'দ্রুত রিপ্লেসমেন্ট সমাধান', 'সময়মতো প্রোডাক্ট রিপ্লেসমেন্ট না পাওয়ার সমস্যাটি আমরা উপলব্ধি করি। আপনার ব্যবসা যেন কোনো কারণে আটকে না থাকে, সে জন্য দ্রুততম সময়ে রিপ্লেসমেন্ট নিশ্চিত করতে আমরা প্রতিশ্রুতিবদ্ধ।'],
      ['check', 'purple', 'নিখুঁত কোয়ালিটি কন্ট্রোল', 'উৎপাদন থেকে শুরু করে প্যাকেজিং, ডেলিভারি ও গ্রাহকের হাতে পৌঁছানো পর্যন্ত প্রতিটি ধাপে পণ্যের সেরা কোয়ালিটি নিশ্চিত করাই আমাদের প্রথম অগ্রাধিকার।'],
      ['truck', 'orange', 'ঝামেলাহীন হোম ডেলিভারি', 'পণ্য গ্রহণের জন্য যেন আপনাদের মূল্যবান সময় নষ্ট করে ট্রান্সপোর্টে দৌড়াদৌড়ি করতে না হয়, সে জন্য আমরা সরাসরি ডিলারের কাছে হোম ডেলিভারি নিশ্চিত করার চেষ্টা করি।'],
  ];
  $qualities = [['shield', 'Long Life'], ['wrench', 'Low Maintenance'], ['gauge', 'High Performance'], ['check', 'Trust & Reliability']];
@endphp

<section class="container-xl container sf-sec" aria-labelledby="promiseH" lang="bn">
  <div class="dp">
    <div class="dp-body">
      <h2 id="promiseH">প্রিয় ও সম্মানিত অংশীদারগণ,<span>আসসালামু আলাইকুম</span></h2>
      <p class="dp-intro">ব্যবসা মানেই পরস্পরের আস্থা ও বিশ্বাসের সম্পর্ক। আপনারা যেন নিশ্চিন্তে ও দীর্ঘমেয়াদে আমাদের সাথে ব্যবসা পরিচালনা করতে পারেন, সে লক্ষ্যে আমরা কিছু বিশেষ প্রতিশ্রুতি নিয়ে কাজ করছি:</p>

      <ol class="dp-list">
        @foreach($promises as [$ic, $tone, $title, $text])
          <li class="dp-item {{ $tone }}">
            <span class="dp-ic" aria-hidden="true">{!! icon($ic, 22) !!}</span>
            <div><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
          </li>
        @endforeach
      </ol>
    </div>

    <div class="dship" id="dealership">
      <div class="dship-main">
        <h3>{{ setting('home_dealership_title', 'ডিলারশিপের জন্য আবেদন করুন') }}</h3>
        <p>{{ setting('home_dealership_text', 'আপনার এলাকায় আমাদের ব্যাটারির ডিলার হতে অনলাইনে আবেদন করুন। আবেদন যাচাই করে আমাদের টিম আপনার সাথে যোগাযোগ করবে।') }}</p>
        <div class="dship-brands">
          @foreach([['pollo-sm.webp', 'Pollo Supreme', 60], ['voxa-dark-sm.webp', 'VOXA', 132], ['nexcell-sm.webp', 'Nexcell', 91]] as [$file, $alt, $w])
            <img src="{{ asset('images/sf/brands/'.$file) }}" alt="{{ $alt }}" width="{{ $w }}" height="30" loading="lazy">
          @endforeach
        </div>
        <a href="{{ route('dealership.apply') }}" class="btn-sf">আবেদন ফরম পূরণ করুন {!! icon('arrow-right', 17) !!}</a>
      </div>
      <div class="dship-need">
        <h4>আবেদনের জন্য যা যা লাগবে</h4>
        <ul>
          @foreach(['পাসপোর্ট সাইজের ছবি', 'ট্রেড লাইসেন্সের ছবি বা PDF', 'এন আই ডি এর ছবি বা PDF', 'ব্যাংক একাউন্টের তথ্য', 'দুই জন নমিনির নাম, ঠিকানা ও মোবাইল'] as $need)
            <li>{!! icon('check', 18) !!}<span>{{ $need }}</span></li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>

  <div class="dp-foot">
    <blockquote>
      আপনারা আমাদের কেবল ব্যবসায়িক অংশীদার নন, আমাদের পথচলার মূল অনুপ্রেরণা। আপনাদের আস্থা, সহযোগিতা ও ভালোবাসাকে পাথেয় করেই আমরা এগিয়ে যেতে চাই।
      <small>সবাইকে সাথে থাকার জন্য আন্তরিক ধন্যবাদ। আপনাদের সুস্বাস্থ্য, দীর্ঘায়ু ও ব্যবসায়িক উত্তরোত্তর সাফল্য কামনা করি।</small>
    </blockquote>
    <a href="tel:{{ preg_replace('/[^\d+]/', '', $promiseHotline) }}" class="dp-call">
      <span class="ic" aria-hidden="true">{!! icon('phone-call', 22) !!}</span>
      <span><small>যেকোনো প্রয়োজনে বা বিস্তারিত জানতে কল করুন</small><b>{{ $promiseHotline }}</b></span>
    </a>
  </div>

  <ul class="dp-qual" lang="en">
    @foreach($qualities as [$ic, $label])
      <li>{!! icon($ic, 18) !!} {{ $label }}</li>
    @endforeach
  </ul>
</section>

@once
@push('head')
<style>
.dp{background:#fff;border-radius:var(--r-lg);overflow:hidden;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.dp-body{padding:28px 30px}
.dp-body h2{font-size:26px;font-weight:700;line-height:1.35;color:#15803d;margin:0 0 10px}
.dp-body h2 span{display:block;color:#c8102e}
.dp-intro{color:#374151;font-size:16.5px;line-height:1.75;margin:0 0 18px}
.dp-list{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.dp-item{display:grid;grid-template-columns:48px minmax(0,1fr);gap:14px;align-items:start;padding:14px 16px;border:1px solid var(--line);border-left:4px solid var(--tone);border-radius:var(--r)}
.dp-item.green{--tone:#15803d}.dp-item.blue{--tone:#2c3c8e}.dp-item.purple{--tone:#6e2594}.dp-item.orange{--tone:#ea580c}
.dp-ic{width:48px;height:48px;border-radius:50%;background:var(--tone);color:#fff;display:flex;align-items:center;justify-content:center}
.dp-item h3{font-size:18px;font-weight:700;color:var(--tone);margin:2px 0 4px}
.dp-item p{margin:0;color:#374151;font-size:15.5px;line-height:1.75}
.dship{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);border-top:1px solid var(--line)}
.dship-main{padding:26px 30px}
.dship-main h3{font-size:22px;font-weight:700;line-height:1.35;margin:0 0 8px;color:var(--text)}
.dship-main p{color:#374151;font-size:15.5px;line-height:1.7;margin:0 0 18px;max-width:60ch}
.dship-brands{display:flex;flex-wrap:wrap;align-items:center;gap:12px 28px;margin-bottom:20px}
.dship-brands img{height:30px;width:auto}
.dship-need{padding:26px 30px;background:var(--page);border-left:1px solid var(--line)}
.dship-need h4{font-size:16px;font-weight:700;margin:0 0 14px}
.dship-need ul{list-style:none;padding:0;margin:0;display:grid;gap:12px}
.dship-need li{display:flex;gap:10px;align-items:flex-start;font-size:15px;line-height:1.5}
.dship-need li svg{flex:0 0 auto;margin-top:2px;color:var(--ok)}
.dp-foot{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:16px;align-items:stretch;margin-top:16px}
.dp-foot blockquote{margin:0;padding:18px 22px;background:var(--second);color:#fff;border-radius:var(--r-lg);font-size:16px;line-height:1.7;font-weight:500}
.dp-foot blockquote small{display:block;margin-top:6px;font-size:14px;color:rgba(255,255,255,.75);font-weight:400}
.dp-call{display:flex;align-items:center;gap:14px;padding:16px 22px;background:#fde047;color:#111827;border-radius:var(--r-lg);transition:background .18s}
.dp-call:hover{background:#facc15;color:#111827}
.dp-call .ic{width:52px;height:52px;border-radius:50%;background:#dc2626;color:#fff;display:flex;align-items:center;justify-content:center;flex:0 0 auto}
.dp-call small{display:block;font-size:13.5px;font-weight:500}
.dp-call b{display:block;font-size:28px;font-weight:700;letter-spacing:.5px;line-height:1.2;color:#b91c1c;white-space:nowrap}
.dp-qual{list-style:none;padding:0;margin:16px 0 0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.dp-qual li{display:flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:0 12px;background:#fff;border:1px solid var(--line);border-radius:var(--r);font-size:13.5px;font-weight:700;letter-spacing:.3px;text-transform:uppercase;color:#1f2937;text-align:center}
.dp-qual li svg{color:var(--accent);flex:0 0 auto}
@media(max-width:991.98px){
  .dp-list{grid-template-columns:minmax(0,1fr)}
  .dp-foot{grid-template-columns:minmax(0,1fr)}
  .dp-qual{grid-template-columns:repeat(2,minmax(0,1fr))}
  .dship{grid-template-columns:minmax(0,1fr)}
  .dship-need{border-left:0;border-top:1px solid var(--line)}
}
@media(max-width:575.98px){
  .dp-body{padding:18px 16px}
  .dp-body h2{font-size:21px}
  .dp-item{grid-template-columns:40px minmax(0,1fr);gap:10px;padding:12px}
  .dp-ic{width:40px;height:40px}
  .dp-ic svg{width:18px;height:18px}
  .dp-item h3{font-size:16px}
  .dp-foot blockquote{padding:16px;font-size:15px}
  .dp-call{padding:14px 16px}
  .dp-call b{font-size:24px}
  .dp-qual li{font-size:12px;min-height:44px}
  .dship-main,.dship-need{padding:18px 16px}
  .dship-main h3{font-size:19px}
  .dship-main .btn-sf{width:100%}
  .dship-brands img{height:24px}
}
</style>
@endpush
@endonce
