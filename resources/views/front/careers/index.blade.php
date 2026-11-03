@extends('front.layout')

@section('title', 'চাকরির জন্য আবেদন')
@section('meta_description', 'Job circulars at SF Enterprise. Apply online or drop your CV.')

@push('head')
@include('front.careers.partials.form-styles')
<style>
.cr-grid{display:grid;grid-template-columns:minmax(0,1fr) 400px;gap:20px;align-items:start}
.cr-jobs{display:grid;gap:12px}
.cr-job{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:12px 20px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:18px 20px}
.cr-job:hover{border-color:var(--second)}
.cr-job h2{font-size:17px;font-weight:600;margin:0 0 6px}
.cr-job h2 a:hover{color:var(--accent)}
.cr-meta{display:flex;flex-wrap:wrap;gap:6px 16px;font-size:13.5px;color:#4b5563}
.cr-meta span{display:inline-flex;align-items:center;gap:5px}
.cr-meta svg{color:var(--muted)}
.cr-dead{font-size:13px;color:var(--accent-2);font-weight:600;margin-top:6px}
.cr-empty{background:#fff;border:1px solid var(--line);border-radius:var(--r);padding:32px 20px;text-align:center;color:#4b5563}
.cr-empty h2{font-size:18px;color:var(--text);margin-bottom:6px}
#cv-drop{scroll-margin-top:80px}
@media(max-width:991.98px){.cr-grid{grid-template-columns:minmax(0,1fr)}}
@media(max-width:575.98px){.cr-job{grid-template-columns:minmax(0,1fr);padding:16px}.cr-job .btn-sf{width:100%}}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<span lang="bn">চাকরির জন্য আবেদন</span>
  </nav>

  <div class="cr-head">
    <h1 lang="bn">চাকরির জন্য আবেদন</h1>
    <p lang="bn">{{ setting('site_name', 'SF Enterprise') }} এ নিয়োগ চলছে। নিচের পদে সরাসরি আবেদন করুন, অথবা ভবিষ্যতের জন্য আপনার সিভি জমা দিন।</p>
  </div>

  <div class="cr-grid">
    <section aria-labelledby="jobsH">
      <h2 id="jobsH" class="visually-hidden">Open positions</h2>
      @if($jobs->isEmpty())
        <div class="cr-empty">
          <h2>No open positions right now</h2>
          <p class="mb-0">Drop your CV and we will contact you when a matching position opens.</p>
        </div>
      @else
        <div class="cr-jobs">
          @foreach($jobs as $job)
            <article class="cr-job">
              <div>
                <h2><a href="{{ route('careers.show', $job) }}">{{ $job->title }}</a></h2>
                <div class="cr-meta">
                  <span>{!! icon('map-pin', 14) !!} {{ $job->location }}</span>
                  <span>{!! icon('clock', 14) !!} {{ $job->employment_type->label() }}</span>
                  @if($job->vacancies)<span>{!! icon('user', 14) !!} {{ $job->vacancies }} {{ \Illuminate\Support\Str::plural('vacancy', $job->vacancies) }}</span>@endif
                  @if($job->salary)<span>{!! icon('tag', 14) !!} {{ $job->salary }}</span>@endif
                </div>
                @if($job->deadline)<div class="cr-dead">Apply by {{ $job->deadline->format('d M Y') }}</div>@endif
              </div>
              <a href="{{ route('careers.show', $job) }}" class="btn-sf blue">View &amp; Apply</a>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    <aside class="cr-box" id="cv-drop" aria-labelledby="cvH">
      <h2 id="cvH">Drop your CV</h2>
      <p class="sub">No matching position? Send your CV and we will keep it for future openings.</p>
      @if(session('cv_dropped'))
        <div class="cr-ok" role="status">{!! icon('check', 18) !!}<span><b>CV received.</b>We will contact you if a matching position opens.</span></div>
      @endif
      <form action="{{ route('careers.cv-drop') }}" method="POST" enctype="multipart/form-data" class="cr-form" novalidate>
        @csrf
        <div class="cr-trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="mb-3">
          <label for="cvName">Full name <span class="req">*</span></label>
          <input type="text" id="cvName" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" maxlength="120" autocomplete="name" required>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label for="cvPhone">Mobile number <span class="req">*</span></label>
          <input type="tel" id="cvPhone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="01XXXXXXXXX" maxlength="14" autocomplete="tel" required>
          @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label for="cvEmail">Email</label>
          <input type="email" id="cvEmail" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" maxlength="150" autocomplete="email">
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label for="cvPosition">Position you want <span class="req">*</span></label>
          <input type="text" id="cvPosition" name="position" value="{{ old('position') }}" class="form-control @error('position') is-invalid @enderror" placeholder="e.g. Sales Officer, Accountant" maxlength="150" required>
          @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label for="cvMsg">Short note</label>
          <textarea id="cvMsg" name="message" rows="3" class="form-control @error('message') is-invalid @enderror" maxlength="3000">{{ old('message') }}</textarea>
          @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label for="cvFile">CV (PDF or Word) <span class="req">*</span></label>
          <div class="cr-file">
            <input type="file" id="cvFile" name="cv" class="form-control @error('cv') is-invalid @enderror" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
            <div class="hint">Max 5 MB.</div>
          </div>
          @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-sf w-100">Submit CV</button>
      </form>
    </aside>
  </div>
</div>
@endsection
