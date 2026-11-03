@extends('admin.layout')

@section('title', $job->exists ? 'Edit Circular' : 'Add Circular')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">{{ $job->exists ? 'Edit Job Circular' : 'Add Job Circular' }}</h2></div>

<div class="card" style="max-width:900px">
  <div class="card-body">
    <form action="{{ $job->exists ? route('admin.jobs.update', $job) : route('admin.jobs.store') }}" method="POST">
      @csrf
      @if($job->exists) @method('PUT') @endif
      <div class="row">
        <div class="col-md-8 mb-3">
          <label class="form-label required">Position</label>
          <input type="text" name="title" value="{{ old('title', $job->title) }}" class="form-control @error('title') is-invalid @enderror" placeholder="e.g. Sales Officer" maxlength="150" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Department</label>
          <input type="text" name="department" value="{{ old('department', $job->department) }}" class="form-control" placeholder="e.g. Sales" maxlength="100">
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label required">Job location</label>
          <input type="text" name="location" value="{{ old('location', $job->location) }}" class="form-control @error('location') is-invalid @enderror" placeholder="e.g. Arambagh, Dhaka" maxlength="120" required>
          @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label required">Employment type</label>
          <select name="employment_type" class="form-select">
            @foreach(\App\Enums\EmploymentType::cases() as $t)
              <option value="{{ $t->value }}" @selected(old('employment_type', $job->employment_type?->value) === $t->value)>{{ $t->label() }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Vacancies</label>
          <input type="number" name="vacancies" value="{{ old('vacancies', $job->vacancies) }}" class="form-control" min="1">
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">Salary</label>
          <input type="text" name="salary" value="{{ old('salary', $job->salary) }}" class="form-control" placeholder="e.g. 18,000 - 25,000 or Negotiable" maxlength="100">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Experience</label>
          <input type="text" name="experience" value="{{ old('experience', $job->experience) }}" class="form-control" placeholder="e.g. 1-3 years" maxlength="100">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label">Application deadline</label>
          <input type="date" name="deadline" value="{{ old('deadline', $job->deadline?->format('Y-m-d')) }}" class="form-control @error('deadline') is-invalid @enderror">
          @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Summary</label>
        <textarea name="summary" rows="3" class="form-control" maxlength="2000" placeholder="Two or three lines about the role">{{ old('summary', $job->summary) }}</textarea>
      </div>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Responsibilities</label>
          <textarea name="responsibilities" rows="7" class="form-control" maxlength="5000" placeholder="One point per line">{{ old('responsibilities', $job->responsibilities) }}</textarea>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Requirements</label>
          <textarea name="requirements" rows="7" class="form-control" maxlength="5000" placeholder="One point per line">{{ old('requirements', $job->requirements) }}</textarea>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Benefits</label>
        <textarea name="benefits" rows="4" class="form-control" maxlength="3000" placeholder="One point per line">{{ old('benefits', $job->benefits) }}</textarea>
      </div>
      <label class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $job->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-check-label">Show on website</span>
      </label>
      <button class="btn btn-primary">{{ $job->exists ? 'Update' : 'Publish' }}</button>
      <a href="{{ route('admin.jobs.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection
