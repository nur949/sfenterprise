@extends('front.layout')

@section('title', 'Notice Board')
@section('meta_description', 'Latest notices and announcements from SF Enterprise.')

@push('head')
<style>
.nb-head{background:#fff;border-radius:var(--r);padding:20px 24px;box-shadow:0 1px 2px rgba(16,24,40,.06);margin-bottom:16px}
.nb-head h1{font-size:26px;font-weight:700;margin:0 0 4px}
.nb-head p{margin:0;color:#4b5563}
.nb-list{background:#fff;border-radius:var(--r);box-shadow:0 1px 2px rgba(16,24,40,.06);overflow:hidden}
.nb-item{display:grid;grid-template-columns:72px minmax(0,1fr) auto;gap:16px;align-items:center;padding:16px 20px;border-bottom:1px solid var(--line)}
.nb-item:last-child{border-bottom:0}
.nb-item:hover{background:#fafbfc}
.nb-date{text-align:center;border:1px solid var(--line);border-radius:var(--r);padding:6px 0;line-height:1.1}
.nb-date b{display:block;font-size:22px;color:var(--accent)}
.nb-date small{font-size:12px;color:var(--muted);text-transform:uppercase}
.nb-item h2{font-size:16px;font-weight:600;margin:0 0 2px;line-height:1.4}
.nb-item h2 a:hover{color:var(--accent)}
.nb-item p{margin:0;color:#4b5563;font-size:14px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.nb-tag{display:inline-block;margin-right:6px;padding:2px 8px;border-radius:4px;background:var(--accent-soft);color:var(--accent-2);font-size:11.5px;font-weight:600;vertical-align:2px}
.nb-file{display:inline-flex;align-items:center;gap:4px;font-size:13px;color:var(--second);white-space:nowrap}
@media(max-width:575.98px){
  .nb-head{padding:16px}
  .nb-item{grid-template-columns:56px minmax(0,1fr);padding:14px}
  .nb-item .nb-file{grid-column:2}
  .nb-date b{font-size:18px}
}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<span>Notice Board</span>
  </nav>

  <div class="nb-head">
    <h1>Notice Board</h1>
    <p>Announcements for customers, dealers and our team.</p>
  </div>

  @if($notices->isEmpty())
    <div class="sf-empty">{!! icon('list', 40) !!}<h2>No notices right now</h2><p>Check back later for announcements.</p></div>
  @else
    <div class="nb-list">
      @foreach($notices as $notice)
        <article class="nb-item">
          <div class="nb-date"><b>{{ $notice->date->timezone('Asia/Dhaka')->format('d') }}</b><small>{{ $notice->date->timezone('Asia/Dhaka')->format('M Y') }}</small></div>
          <div>
            <h2>@if($notice->is_pinned)<span class="nb-tag">Pinned</span>@endif<a href="{{ route('notices.show', $notice) }}">{{ $notice->title }}</a></h2>
            @if($notice->body)<p>{{ \Illuminate\Support\Str::limit($notice->body, 180) }}</p>@endif
          </div>
          @if($notice->attachment)<a href="{{ asset($notice->attachment) }}" class="nb-file" target="_blank" rel="noopener">{!! icon('package', 14) !!} {{ $notice->isPdf() ? 'PDF' : 'Image' }}</a>@endif
        </article>
      @endforeach
    </div>
    <div class="mt-4">{{ $notices->links() }}</div>
  @endif
</div>
@endsection
