@extends('admin.layout')

@section('title', 'Application: '.$application->name)

@section('content')
@php
  $a = $application;
@endphp
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <div class="page-pretitle"><a href="{{ route('admin.applications.index') }}">Applications</a></div>
      <h2 class="page-title">{{ $a->name }}</h2>
    </div>
    <div class="col-auto btn-list">
      <a href="{{ route('admin.applications.cv', $a) }}" class="btn btn-primary">Download CV</a>
      <form action="{{ route('admin.applications.resend', $a) }}" method="POST">@csrf<button class="btn btn-outline-primary">{{ $a->mailed_at ? 'Mail again' : 'Send by mail' }}</button></form>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">{{ $a->type->label() }}: {{ $a->position }}</h3></div>
      <div class="card-body">
        <dl class="row mb-0">
          @foreach(array_filter([
            'Mobile' => $a->phone,
            'Email' => $a->email,
            'Date of birth' => $a->date_of_birth?->format('d M Y'),
            'Gender' => $a->gender ? \App\Models\JobApplication::GENDERS[$a->gender] ?? $a->gender : null,
            'Address' => $a->address,
            'Education' => trim($a->education.($a->institution ? ', '.$a->institution : '')) ?: null,
            'Experience' => $a->experience_years !== null ? $a->experience_years.' years' : null,
            'Current / last company' => $a->current_company,
            'Expected salary' => $a->expected_salary,
            'CV file' => $a->cv_name,
            'Received' => $a->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A'),
            'Mailed' => $a->mailed_at ? $a->mailed_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') : 'Not mailed',
          ]) as $label => $value)
            <dt class="col-sm-4 text-secondary fw-normal">{{ $label }}</dt>
            <dd class="col-sm-8">
              @if($label === 'Mobile')<a href="tel:{{ preg_replace('/[^\d+]/', '', $value) }}">{{ $value }}</a>
              @elseif($label === 'Email')<a href="mailto:{{ $value }}">{{ $value }}</a>
              @else{{ $value }}@endif
            </dd>
          @endforeach
        </dl>
        @if($a->message)
          <hr>
          <div class="text-secondary small mb-1">Message / cover letter</div>
          <div>{!! nl2br(e($a->message)) !!}</div>
        @endif
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Status</h3></div>
      <div class="card-body">
        <form action="{{ route('admin.applications.update', $a) }}" method="POST" class="d-flex gap-2">
          @csrf @method('PUT')
          <select name="status" class="form-select">
            @foreach(\App\Enums\ApplicationStatus::cases() as $s)<option value="{{ $s->value }}" @selected($a->status === $s)>{{ $s->label() }}</option>@endforeach
          </select>
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
    <form action="{{ route('admin.applications.destroy', $a) }}" method="POST" class="mt-3" onsubmit="return confirm('Delete this application and its CV?')">
      @csrf @method('DELETE')
      <button class="btn btn-outline-danger w-100">Delete application</button>
    </form>
  </div>
</div>
@endsection
