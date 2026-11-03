{{-- Announcement ticker under the menu on every page: open job circulars, the dealership application and the
     latest Notice Board notices (or the fixed home notice when there are none), running like a notice board. --}}
@php
  $tickerItems = [];
  foreach (\App\Models\JobPost::open()->take(2)->get(['title', 'slug']) as $job) {
      $tickerItems[] = ['চাকরির বিজ্ঞপ্তি', $job->title.' পদে নিয়োগ চলছে, আবেদন করুন', route('careers.show', $job), 'job'];
  }
  $tickerItems[] = ['ডিলারশিপ', 'এই তিনটি ব্র্যান্ডের ডিলারশিপ নিতে আবেদন করুন', route('dealership.apply'), 'dealer'];
  // Client's three own brands, shown as logos inside the dealership and job items.
  $tickerBrands = [['pollo-sm.webp', 'Pollo Supreme', 48], ['voxa-dark-sm.webp', 'VOXA', 106], ['nexcell-sm.webp', 'Nexcell', 73]];
  $tickerNotices = \App\Models\Notice::listed()->take(3)->get(['title', 'slug']);
  foreach ($tickerNotices as $n) {
      $tickerItems[] = ['নোটিশ', $n->title, route('notices.show', $n), 'notice'];
  }
  if ($tickerNotices->isEmpty() && ($homeNotice = setting('home_notice'))) {
      $tickerItems[] = ['নোটিশ', $homeNotice, route('notices'), 'notice'];
  }
  // Longer text runs longer, so the speed stays the same whatever the admin writes.
  $tickerSeconds = max(28, (int) round(mb_strlen(implode(' ', array_column($tickerItems, 1))) / 5));
@endphp
<div class="st-ticker" role="region" aria-label="ঘোষণা" lang="bn">
  <div class="container-xl container">
    <div class="tk">
      <a href="{{ route('notices') }}" class="tk-label">ঘোষণা</a>
      <div class="tk-run">
        <div class="tk-track" style="--tk-dur: {{ $tickerSeconds }}s">
          @foreach([false, true] as $copy)
            {{-- The list is drawn twice so the loop has no gap; the copy is hidden from screen readers. --}}
            <div class="tk-list" @if($copy) aria-hidden="true" @endif>
              @foreach($tickerItems as [$tag, $text, $url, $kind])
                <a href="{{ $url }}" @if($copy) tabindex="-1" @endif><b class="tk-tag {{ $kind }}">{{ $tag }}:</b>
                  @if(in_array($kind, ['dealer', 'job'], true))
                    <span class="tk-brands">@foreach($tickerBrands as [$file, $alt, $w])<img src="{{ asset('images/sf/brands/'.$file) }}" alt="{{ $copy ? '' : $alt }}" width="{{ $w }}" height="24">@endforeach</span>
                  @endif
                  {{ $text }}</a>
              @endforeach
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
