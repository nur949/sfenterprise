@extends('admin.layout')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
<div class="page-header mb-3">
  <h2 class="page-title">{{ $product->exists ? 'Edit Product' : 'Add Product' }}</h2>
</div>

<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if($product->exists) @method('PUT') @endif
  <div class="row row-cards">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label required">Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $product->subtitle) }}" class="form-control" placeholder="256GB | Titanium">
            <div class="text-secondary small mt-1">Short spec line under the name on product cards.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Product Video</label>
            <input type="text" name="video_url" value="{{ old('video_url', $product->video_url) }}" class="form-control @error('video_url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=...">
            @error('video_url')<div class="invalid-feedback">Use a YouTube or Vimeo link, or a direct .mp4 / .webm file URL.</div>@enderror
            <div class="text-secondary small mt-1">YouTube, Vimeo or a direct .mp4 link. Shown as a slide in the product page gallery.</div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label required">Category</label>
              <select name="category_id" class="form-select" required>
                <option value="">Select category</option>
                @foreach($categories->whereNull('parent_id')->sortBy('sort_order') as $root)
                  <optgroup label="{{ $root->name }}">
                    @foreach(collect([$root])->merge($categories->where('parent_id', $root->id)->sortBy('sort_order')) as $cat)
                      <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->id === $root->id ? $cat->name.' (all)' : $cat->name }}</option>
                    @endforeach
                  </optgroup>
                @endforeach
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">SKU</label>
              <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control">
            </div>
          </div>
          <div class="row">
            <div class="col-md-3 mb-3">
              <label class="form-label required">Regular Price</label>
              <input type="number" step="0.01" name="regular_price" value="{{ old('regular_price', $product->regular_price) }}" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Sale Price</label>
              <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="form-control">
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label">Dealer Price</label>
              <input type="number" step="0.01" name="dealer_price" value="{{ old('dealer_price', $product->dealer_price) }}" class="form-control">
              <div class="text-secondary small mt-1">Shown on the Dealer Price page.</div>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label required">Stock</label>
              <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 100) }}" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Short Description</label>
            <textarea name="short_description" rows="2" class="form-control">{{ old('short_description', $product->short_description) }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Full Description</label>
            <textarea name="description" class="form-control rich-editor">{{ old('description', $product->description) }}</textarea>
            <div class="text-secondary small mt-1">Use the toolbar to format text and insert images — drag &amp; drop or paste images straight into the editor.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Usage guide <span lang="bn">(ব্যবহারবিধি)</span></label>
            <textarea name="usage_guide" class="form-control rich-editor">{{ old('usage_guide', $product->usage_guide) }}</textarea>
            <div class="text-secondary small mt-1">First charge and daily care steps. Shown in its own tab on the product page and linked under the buy buttons. Leave empty to hide.</div>
          </div>
        </div>
      </div>
      <div class="card mt-3">
        <div class="card-header"><h3 class="card-title">Battery specs</h3></div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Brand</label>
              <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="form-control" list="brandList" placeholder="Pollo Supreme">
              <datalist id="brandList">@foreach(\App\Models\Product::whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand') as $b)<option value="{{ $b }}">@endforeach</datalist>
            </div>
            <div class="col-md-8 mb-3">
              <label class="form-label">Series</label>
              <input type="text" name="series" value="{{ old('series', $product->series) }}" class="form-control" list="seriesList" placeholder="Pollo Supreme HPD">
              <datalist id="seriesList">@foreach(\App\Models\Product::whereNotNull('series')->distinct()->orderBy('series')->pluck('series') as $sr)<option value="{{ $sr }}">@endforeach</datalist>
              <div class="text-secondary small mt-1">Products in the same series show as capacity choices on each other's page.</div>
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Voltage (V)</label>
              <input type="number" name="voltage" value="{{ old('voltage', $product->voltage) }}" class="form-control" min="1" placeholder="12">
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Capacity (Ah)</label>
              <input type="number" name="capacity_ah" value="{{ old('capacity_ah', $product->capacity_ah) }}" class="form-control" min="1" placeholder="200">
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Plates</label>
              <input type="number" name="plates" value="{{ old('plates', $product->plates) }}" class="form-control" min="1">
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Warranty (months)</label>
              <input type="number" name="warranty_months" value="{{ old('warranty_months', $product->warranty_months) }}" class="form-control" min="0">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Technology</label>
              <input type="text" name="technology" value="{{ old('technology', $product->technology) }}" class="form-control" list="techList">
              <datalist id="techList">@foreach(\App\Models\Product::TECHNOLOGIES as $t)<option value="{{ $t }}">@endforeach</datalist>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Terminal layout</label>
              <input type="text" name="terminal_layout" value="{{ old('terminal_layout', $product->terminal_layout) }}" class="form-control" placeholder="Left positive (L)">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Cold cranking amps</label>
              <input type="number" name="cca" value="{{ old('cca', $product->cca) }}" class="form-control" min="1" placeholder="Car batteries">
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Length (mm)</label>
              <input type="number" name="length_mm" value="{{ old('length_mm', $product->length_mm) }}" class="form-control" min="1">
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Width (mm)</label>
              <input type="number" name="width_mm" value="{{ old('width_mm', $product->width_mm) }}" class="form-control" min="1">
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Height (mm)</label>
              <input type="number" name="height_mm" value="{{ old('height_mm', $product->height_mm) }}" class="form-control" min="1">
            </div>
            <div class="col-6 col-md-3 mb-3">
              <label class="form-label">Weight (kg)</label>
              <input type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', $product->weight_kg) }}" class="form-control" min="0">
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Recommended for</label>
              <input type="text" name="recommended_for" value="{{ old('recommended_for', $product->recommended_for) }}" class="form-control" placeholder="IPS and inverters; private car, jeep, micro bus">
            </div>
            <div class="col-12">
              <label class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="dry_charged" value="1" {{ old('dry_charged', $product->dry_charged) ? 'checked' : '' }}>
                <span class="form-check-label">Supplied dry charged (electrolyte filled before use)</span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header"><h3 class="card-title">Service options</h3></div>
        <div class="card-body">
          <div class="text-secondary small mb-3">Leave a field empty to hide that option on the product page. Amounts are per battery.</div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Old battery exchange discount</label>
              <input type="number" step="0.01" name="exchange_discount" value="{{ old('exchange_discount', $product->exchange_discount) }}" class="form-control" min="0">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Electrolyte (filled and charged)</label>
              <input type="number" step="0.01" name="acid_fill_price" value="{{ old('acid_fill_price', $product->acid_fill_price) }}" class="form-control" min="0">
              <div class="text-secondary small mt-1">Buyers choose with or without electrolyte; this amount is added for "with". Empty hides the choice.</div>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Installation</label>
              <input type="number" step="0.01" name="install_price" value="{{ old('install_price', $product->install_price) }}" class="form-control" min="0">
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label">Cover Image</label>
            @if($product->image)
              <div class="mb-2"><img src="{{ $product->image_url }}" style="max-width:120px;border-radius:8px"></div>
            @endif
            <input type="file" name="image" class="form-control" accept="image/*">
            <div class="text-secondary small mt-1">Shown on product cards, cart and orders.</div>
          </div>

          <div class="mb-3">
            <label class="form-label">Gallery Images</label>
            <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
            <div class="text-secondary small mt-1">Select multiple files at once (up to 10 per upload, 4MB each). Shown as thumbnails on the product page.</div>
          </div>

          @if($product->exists && $product->images->isNotEmpty())
            <div class="mb-2">
              <label class="form-label">Current Gallery ({{ $product->images->count() }})</label>
              <div class="row g-2">
                @foreach($product->images as $img)
                  <div class="col-4 col-md-3">
                    <div class="border rounded p-1 h-100 d-flex flex-column">
                      <img src="{{ asset($img->path) }}" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:6px">
                      <div class="btn-list mt-1 justify-content-center">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('cover-{{ $img->id }}').submit()">Cover</button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="if(confirm('Remove this image?')) document.getElementById('delimg-{{ $img->id }}').submit()">Delete</button>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif
          <div class="mb-3">
            <label class="form-label">Badge</label>
            <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" class="form-control" list="badgeList" placeholder="Hot, New, Sale, Best Seller ...">
            <datalist id="badgeList">@foreach(array_keys(\App\Models\Product::BADGE_COLORS) as $b)<option value="{{ ucwords($b) }}">@endforeach</datalist>
          </div>
          <div class="mb-3">
            <label class="form-label">Colors</label>
            <input type="text" name="colors" value="{{ old('colors', implode(', ', $product->colors ?? [])) }}" class="form-control" placeholder="#111827, #f8fafc">
            <div class="text-secondary small mt-1">Hex codes, comma separated. Shown as swatches and used by the color filter.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Sizes</label>
            <input type="text" name="sizes" value="{{ old('sizes', implode(', ', $product->sizes ?? [])) }}" class="form-control" placeholder="S, M, L, XL">
          </div>
          <label class="form-label">Show in Sections</label>
          @foreach(\App\Models\Product::FLAGS as $flag => $label)
            <label class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="{{ $flag }}" value="1" {{ old($flag, $product->$flag) ? 'checked' : '' }}>
              <span class="form-check-label">{{ $label }}</span>
            </label>
          @endforeach
          <hr class="my-2">
          <label class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
            <span class="form-check-label">Active</span>
          </label>
          <div class="mt-3">
            <button class="btn btn-primary w-100">{{ $product->exists ? 'Update Product' : 'Create Product' }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

@include('admin.partials.editor')

@if($product->exists)
  @foreach($product->images as $img)
    <form id="cover-{{ $img->id }}" action="{{ route('admin.products.images.cover', [$product, $img]) }}" method="POST">@csrf</form>
    <form id="delimg-{{ $img->id }}" action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST">@csrf @method('DELETE')</form>
  @endforeach
@endif
@endsection
