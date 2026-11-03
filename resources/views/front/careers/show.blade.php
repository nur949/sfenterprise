@extends('front.layout')

@section('title', $job->title.' | Careers')
@section('meta_description', \Illuminate\Support\Str::limit($job->title.' at '.setting('site_name', 'SF Enterprise').'. '.$job->summary, 155))

@push('head')
@include('front.careers.partials.form-styles')
<style>
.jd{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:20px;align-items:start}
.jd-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1px;background:var(--line);border:1px solid var(--line);border-radius:var(--r);overflow:hidden;margin:16px 0 4px}
.jd-facts div{background:#fff;padding:10px 14px}
.jd-facts small{display:block;color:var(--muted);font-size:12px}
.jd-facts b{font-size:14.5px;font-weight:600}
.jd-sec{margin-top:22px}
.jd-sec h3{font-size:16px;font-weight:700;margin:0 0 8px}
.jd-sec ul{margin:0;padding-left:1.1rem;color:#1f2937;line-height:1.7}
.jd-sec p{margin:0;color:#1f2937;line-height:1.7}
.jd-side{position:sticky;top:64px}
.jd-side .btn-sf{width:100%}
.jd-closed{background:var(--accent-soft);color:var(--accent-2);border-radius:var(--r);padding:12px 14px;font-weight:600}
#apply{scroll-margin-top:80px;margin-top:20px}
.cr-form fieldset{border:0;padding:0;margin:0 0 6px}
.cr-form legend{font-size:15px;font-weight:700;color:var(--second);border-bottom:1px solid var(--line);padding-bottom:8px;margin-bottom:14px;float:none;width:100%}
.jd-brands{display:flex;flex-wrap:wrap;align-items:center;gap:12px 28px;margin-top:22px;padding:14px 16px;border:1px solid var(--line);border-radius:var(--r)}
.jd-brands span{flex:1 1 100%;font-size:14px;font-weight:600;color:var(--muted)}
.jd-brands img{height:32px;width:auto}
@media(max-width:991.98px){.jd{grid-template-columns:minmax(0,1fr)}.jd-side{position:static}}
@media(max-width:575.98px){.jd-facts{grid-template-columns:minmax(0,1fr)}}
</style>
@endpush

@section('content')
<div class="container-xl container">
  <nav class="sf-crumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" aria-label="Home">{!! icon('home', 15) !!}</a>
    {!! icon('chevron-right', 12) !!}<a href="{{ route('careers') }}"><span lang="bn">চাকরির জন্য আবেদন</span></a>
    {!! icon('chevron-right', 12) !!}<span>{{ $job->title }}</span>
  </nav>

  <div class="jd">
    <div>
      <article class="cr-box">
        <h1 class="h3 fw-bold mb-1">{{ $job->title }}</h1>
        @if($job->department)<div class="text-secondary">{{ $job->department }}</div>@endif
        <div class="jd-facts">
          <div><small>Location</small><b>{{ $job->location }}</b></div>
          <div><small>Employment type</small><b>{{ $job->employment_type->label() }}</b></div>
          @if($job->vacancies)<div><small>Vacancies</small><b>{{ $job->vacancies }}</b></div>@endif
          @if($job->salary)<div><small>Salary</small><b>{{ $job->salary }}</b></div>@endif
          @if($job->experience)<div><small>Experience</small><b>{{ $job->experience }}</b></div>@endif
          <div><small>Deadline</small><b>{{ $job->deadline?->format('d M Y') ?? 'Until filled' }}</b></div>
        </div>
        <div class="jd-brands">
          <span lang="bn">যে ব্র্যান্ডগুলো নিয়ে কাজ করবেন</span>
          @foreach([['pollo-sm.webp', 'Pollo Supreme', 64], ['voxa-dark-sm.webp', 'VOXA', 141], ['nexcell-sm.webp', 'Nexcell', 97]] as [$file, $alt, $w])
            <img src="{{ asset('images/sf/brands/'.$file) }}" alt="{{ $alt }}" width="{{ $w }}" height="32" loading="lazy">
          @endforeach
        </div>
        @if($job->summary)<div class="jd-sec"><p>{!! nl2br(e($job->summary)) !!}</p></div>@endif
        @foreach(['responsibilities' => 'Responsibilities', 'requirements' => 'Requirements', 'benefits' => 'Benefits'] as $field => $heading)
          @if($items = $job->lines($field))
            <div class="jd-sec"><h3>{{ $heading }}</h3><ul>@foreach($items as $item)<li>{{ $item }}</li>@endforeach</ul></div>
          @endif
        @endforeach
      </article>

      <section class="cr-box" id="apply" aria-labelledby="applyH">
        <h2 id="applyH">Apply for this position</h2>
        @if(session('applied'))
          <div class="cr-ok" role="status">{!! icon('check', 18) !!}<span><b>Application submitted.</b>Thank you. We will call you if you are shortlisted.</span></div>
        @elseif(! $job->isOpen())
          <div class="jd-closed">This circular is closed. You can still <a href="{{ route('careers') }}#cv-drop" class="text-decoration-underline">drop your CV</a>.</div>
        @else
          <p class="sub">Fields marked <span class="text-danger">*</span> are required. Your CV must be a PDF or Word file, up to 5 MB.</p>
          <form action="{{ route('careers.apply', $job) }}" method="POST" enctype="multipart/form-data" class="cr-form" novalidate>
            @csrf
            <div class="cr-trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <fieldset>
              <legend>Personal information</legend>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="apName">Full name <span class="req">*</span></label>
                  <input type="text" id="apName" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" maxlength="120" autocomplete="name" required>
                  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                  <label for="apPhone">Mobile number <span class="req">*</span></label>
                  <input type="tel" id="apPhone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="01XXXXXXXXX" maxlength="14" autocomplete="tel" required>
                  @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                  <label for="apEmail">Email</label>
                  <input type="email" id="apEmail" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" maxlength="150" autocomplete="email">
                  @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3 mb-3">
                  <label for="apDob">Date of birth</label>
                  <input type="date" id="apDob" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-control @error('date_of_birth') is-invalid @enderror">
                  @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3 mb-3">
                  <label for="apGender">Gender</label>
                  <select id="apGender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                    <option value="">Select</option>
                    @foreach(\App\Models\JobApplication::GENDERS as $v => $l)<option value="{{ $v }}" @selected(old('gender') === $v)>{{ $l }}</option>@endforeach
                  </select>
                </div>
                <div class="col-12 mb-3">
                  <label for="apAddress">Present address <span class="req">*</span></label>
                  <input type="text" id="apAddress" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" maxlength="255" placeholder="House, road, area, district" autocomplete="street-address" required>
                  @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
            </fieldset>
            <fieldset>
              <legend>Education and experience</legend>
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label for="apEdu">Highest education <span class="req">*</span></label>
                  <select id="apEdu" name="education" class="form-select @error('education') is-invalid @enderror" required>
                    <option value="">Select</option>
                    @foreach(\App\Models\JobApplication::EDUCATION as $e)<option value="{{ $e }}" @selected(old('education') === $e)>{{ $e }}</option>@endforeach
                  </select>
                  @error('education')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-8 mb-3">
                  <label for="apInst">Institution and subject</label>
                  <input type="text" id="apInst" name="institution" value="{{ old('institution') }}" class="form-control" maxlength="150" placeholder="e.g. Dhaka College, BBA">
                </div>
                <div class="col-md-4 mb-3">
                  <label for="apExp">Years of experience <span class="req">*</span></label>
                  <input type="number" id="apExp" name="experience_years" value="{{ old('experience_years') }}" class="form-control @error('experience_years') is-invalid @enderror" min="0" max="50" required>
                  @error('experience_years')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                  <label for="apCompany">Current / last company</label>
                  <input type="text" id="apCompany" name="current_company" value="{{ old('current_company') }}" class="form-control" maxlength="150">
                </div>
                <div class="col-md-4 mb-3">
                  <label for="apSalary">Expected salary</label>
                  <input type="text" id="apSalary" name="expected_salary" value="{{ old('expected_salary') }}" class="form-control" maxlength="60" placeholder="e.g. 25,000">
                </div>
              </div>
            </fieldset>
            <fieldset>
              <legend>CV and cover letter</legend>
              <div class="mb-3">
                <label for="apCv">CV (PDF or Word) <span class="req">*</span></label>
                <div class="cr-file">
                  <input type="file" id="apCv" name="cv" class="form-control @error('cv') is-invalid @enderror" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
                  <div class="hint">Max 5 MB.</div>
                </div>
                @error('cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label for="apMsg">Cover letter</label>
                <textarea id="apMsg" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" maxlength="3000" placeholder="Why you are a good fit for this role">{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </fieldset>
            <label class="form-check mb-3">
              <input type="checkbox" name="agree" value="1" class="form-check-input @error('agree') is-invalid @enderror" {{ old('agree') ? 'checked' : '' }} required>
              <span class="form-check-label">The information I have given is correct.</span>
              @error('agree')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </label>
            <button type="submit" class="btn-sf" style="min-width:220px">Submit application</button>
          </form>
        @endif
      </section>
    </div>

    <aside class="jd-side">
      <div class="cr-box">
        <h2>{{ $job->title }}</h2>
        <p class="sub">{{ $job->location }} &middot; {{ $job->employment_type->label() }}</p>
        @if($job->isOpen())
          <a href="#apply" class="btn-sf blue mb-2">Apply now</a>
          @if($job->deadline)<div class="text-secondary small text-center">Apply by {{ $job->deadline->format('d M Y') }}</div>@endif
        @else
          <div class="jd-closed">Applications closed</div>
        @endif
        <hr>
        <a href="{{ route('careers') }}" class="link-sf">{!! icon('chevron-left', 14) !!} All positions</a>
      </div>
    </aside>
  </div>
</div>
@endsection
