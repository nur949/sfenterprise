@extends('front.layout')

@section('title', $notice->title)
@section('meta_description', \Illuminate\Support\Str::limit((string) $notice->body, 155))

@push('head')
<style>
.nd{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:20px;align-items:start}
.nd-main{background:#fff;border-radius:var(--r);padding:24px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.nd-main h1{font-size:24px;font-weight:700;line-height:1.3;margin:0 0 6px}
.nd-meta{color:var(--muted);font-size:14px;margin-bottom:18px}
.nd-body{color:#1f2937;line-height:1.75;max-width:75ch;overflow-wrap:anywhere}
.nd-body p{margin:0 0 14px}
.nd-table{display:grid;grid-template-columns:auto minmax(0,1fr);max-width:520px;margin:0 0 16px;border:1px solid var(--line);border-left:3px solid var(--accent);border-radius:var(--r);background:#fafbfc}
.nd-table dt,.nd-table dd{margin:0;padding:9px 14px;border-top:1px solid var(--line)}
.nd-table dt{color:var(--muted);font-weight:500}
.nd-table dd{color:var(--ink);font-weight:600;font-variant-numeric:tabular-nums}
.nd-table>dt:first-child,.nd-table>dt:first-child+dd{border-top:0}
.nd-file{margin-top:20px}
.nd-file img{max-width:100%;height:auto;border-radius:var(--r);border:1px solid var(--line)}
.nd-side{background:#fff;border-radius:var(--r);padding:18px;box-shadow:0 1px 2px rgba(16,24,40,.06)}
.nd-side h2{font-size:16px;font-weight:600;margin:0 0 10px}
.nd-side a{display:block;padding:10px 0;border-top:1px solid var(--line);font-size:14px;line-height:1.4}
.nd-side a:hover{color:var(--accent)}
.nd-side small{display:block;color:var(--muted);font-size:12px;margin-top:2px}
@media(max-width:991.98px){.nd{grid-template-columns:minmax(0,1fr)}}
@media(max-width:575.98px){.nd-main{padding:16px}.nd-main h1{font-size:20px}}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<a href="{{ route('notices') }}">Notice Board</a>
    {!! icon('chevron-right', 12) !!}<span>Notice</span>
  </nav>

  <div class="nd">
    <article class="nd-main">
      <h1>{{ $notice->title }}</h1>
      <div class="nd-meta">Published {{ $notice->date->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</div>
      @if($notice->body)
        {{-- Paragraphs split on blank lines; a paragraph made only of "Label: value" lines (bank details and
             the like) is shown as a small table so numbers are easy to read and copy. --}}
        <div class="nd-body">
          @foreach(preg_split('/\R\s*\R/u', trim($notice->body)) as $block)
            @php
              $rows = preg_split('/\R/u', trim($block));
              $isTable = count($rows) > 1 && collect($rows)->every(fn ($r) => preg_match('/^[^:]{1,40}:\s*\S/u', $r));
            @endphp
            @if($isTable)
              <dl class="nd-table">
                @foreach($rows as $row)
                  @php
                    [$label, $value] = array_map('trim', explode(':', $row, 2));
                  @endphp
                  <dt>{{ $label }}</dt><dd>{{ $value }}</dd>
                @endforeach
              </dl>
            @else
              <p>{!! nl2br(e($block)) !!}</p>
            @endif
          @endforeach
        </div>
      @endif
      @if($notice->attachment)
        <div class="nd-file">
          @if($notice->isPdf())
            <a href="{{ asset($notice->attachment) }}" class="btn-sf blue" target="_blank" rel="noopener">{!! icon('package', 16) !!} Open the PDF notice</a>
          @else
            <img src="{{ asset($notice->attachment) }}" alt="{{ $notice->title }}" loading="lazy">
          @endif
        </div>
      @endif
    </article>
    @if($recent->isNotEmpty())
      <aside class="nd-side">
        <h2>More notices</h2>
        @foreach($recent as $r)
          <a href="{{ route('notices.show', $r) }}">{{ $r->title }}<small>{{ $r->date->timezone('Asia/Dhaka')->format('d M Y') }}</small></a>
        @endforeach
      </aside>
    @endif
  </div>
</div>
@endsection
