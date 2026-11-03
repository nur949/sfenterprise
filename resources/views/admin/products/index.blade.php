@extends('admin.layout')

@section('title', 'Products')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col"><h2 class="page-title">Products</h2></div>
    <div class="col-auto">
      <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add Product</a>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form class="row g-2" id="productFilter">
      <div class="col-md-5">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search name, SKU or brand" autocomplete="off" aria-controls="productResults">
      </div>
      <div class="col-md-4">
        <select name="category" class="form-select" aria-controls="productResults">
          <option value="">All categories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-primary w-100">Filter</button>
      </div>
    </form>
  </div>
</div>

<div class="card" id="productResults" aria-live="polite">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Hot Deal</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($products as $product)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="{{ $product->image_url }}" class="table-img" alt="">
                <div>
                  <div class="fw-semibold">{{ Str::limit($product->name, 45) }}</div>
                  <div class="text-secondary small">{{ $product->sku }}</div>
                </div>
              </div>
            </td>
            <td>{{ $product->category->name ?? '—' }}</td>
            <td>
              @if($product->sale_price)<s class="text-secondary">{{ bdt($product->regular_price) }}</s>@endif
              <span class="fw-bold text-success">{{ bdt($product->price) }}</span>
            </td>
            <td>{{ $product->stock }}</td>
            <td>@if($product->is_hot_deal)<span class="badge bg-red-lt">Hot</span>@endif</td>
            <td><span class="badge bg-{{ $product->is_active ? 'green' : 'secondary' }}-lt">{{ $product->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-secondary py-4">No products found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $products->links() }}</div>
</div>

@push('scripts')
<script>
// Live search: typing, a category change or a page link reloads only the results card over AJAX.
(() => {
  const form = document.getElementById('productFilter');
  let timer = null, seq = 0;

  const load = async (url) => {
    const id = ++seq;
    const box = document.getElementById('productResults');
    box.style.opacity = '.6';
    try {
      const res = await fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html'}, credentials: 'same-origin'});
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      if (id !== seq) return; // a newer search already started
      const fresh = doc.getElementById('productResults');
      if (fresh) document.getElementById('productResults').replaceWith(fresh);
      history.replaceState({}, '', url);
    } catch (err) {
      location.href = url;
    } finally {
      if (id === seq) document.getElementById('productResults').style.opacity = '';
    }
  };

  const urlFromForm = () => {
    const url = new URL(location.pathname, location.origin);
    new FormData(form).forEach((v, k) => { if (String(v).trim() !== '') url.searchParams.set(k, String(v).trim()); });
    return url.toString();
  };

  form.addEventListener('submit', (e) => { e.preventDefault(); clearTimeout(timer); load(urlFromForm()); });
  form.q.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => load(urlFromForm()), 300); });
  form.category.addEventListener('change', () => { clearTimeout(timer); load(urlFromForm()); });
  document.addEventListener('click', (e) => {
    const link = e.target.closest('#productResults .pagination a');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault();
    load(link.href);
  });
})();
</script>
@endpush
@endsection
