@extends('admin.layout')

@section('title', 'Photo Gallery')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <h2 class="page-title">Photo Gallery</h2>
      <div class="text-secondary">{{ $photos->total() }} photos on the public <a href="{{ route('gallery') }}" target="_blank" rel="noopener">gallery page</a>. A photo already in the gallery is skipped on upload.</div>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
      @csrf
      <div class="col-md">
        <label class="form-label">Add photos</label>
        <input type="file" name="photos[]" class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror" accept="image/jpeg,image/png,image/webp" multiple required>
        <div class="form-hint">Up to 20 at a time, JPG, PNG or WebP, max 10 MB each. Photos are resized and saved as WebP.</div>
        @error('photos')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @error('photos.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-auto"><button class="btn btn-primary">Upload</button></div>
    </form>
  </div>
</div>

<div class="row row-cards">
  @forelse($photos as $photo)
    <div class="col-6 col-md-4 col-xl-3">
      <div class="card {{ $photo->is_active ? '' : 'opacity-50' }}">
        <a href="{{ asset($photo->image) }}" target="_blank" rel="noopener" class="d-block" style="aspect-ratio:4/3;overflow:hidden">
          <img src="{{ asset($photo->thumb) }}" alt="" loading="lazy" style="width:100%;height:100%;object-fit:cover">
        </a>
        <div class="card-body p-2">
          <form action="{{ route('admin.gallery.update', $photo) }}" method="POST">
            @csrf @method('PUT')
            <input type="text" name="caption" value="{{ $photo->caption }}" class="form-control form-control-sm mb-2" placeholder="Caption (optional)" maxlength="150">
            <select name="album" class="form-select form-select-sm mb-2" aria-label="Album">
              <option value="">No album</option>
              @foreach(\App\Models\GalleryPhoto::ALBUMS as $key => $label)<option value="{{ $key }}" @selected($photo->album === $key)>{{ $label }}</option>@endforeach
            </select>
            <div class="d-flex align-items-center gap-2">
              <input type="number" name="sort_order" value="{{ $photo->sort_order }}" class="form-control form-control-sm" style="width:80px" min="0" title="Sort order, lower shows first">
              <label class="form-check form-switch m-0" title="Show on website">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $photo->is_active ? 'checked' : '' }}>
              </label>
              <button class="btn btn-sm btn-outline-primary ms-auto">Save</button>
            </div>
          </form>
          <form action="{{ route('admin.gallery.destroy', $photo) }}" method="POST" class="mt-2" onsubmit="return confirm('Delete this photo?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger w-100">Delete</button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12"><div class="card"><div class="card-body text-center text-secondary py-5">No photos yet.</div></div></div>
  @endforelse
</div>
<div class="mt-3">{{ $photos->links() }}</div>
@endsection
