<div class="card mb-3">
  <div class="card-body py-2">
    <div class="btn-list">
      @foreach(\App\Http\Controllers\Admin\SettingController::SECTIONS as $key => $label)
        <a href="{{ route('admin.settings', $key) }}" class="btn btn-sm {{ $section === $key ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
      @endforeach
      <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-outline-secondary">Create Page</a>
    </div>
  </div>
</div>
