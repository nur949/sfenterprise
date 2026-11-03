@extends('admin.layout')

@section('title', 'Dealers')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <h2 class="page-title">Dealers</h2>
      <div class="text-secondary">Shown on the public <a href="{{ route('dealers') }}" target="_blank" rel="noopener">Find a Dealer</a> page.</div>
    </div>
    <div class="col-auto"><a href="{{ route('admin.dealers.create') }}" class="btn btn-primary">Add Dealer</a></div>
  </div>
</div>

<div class="card mb-3 {{ dealers_enabled() ? '' : 'border-warning' }}">
  <div class="card-body d-flex flex-wrap align-items-center gap-3">
    <div class="me-auto">
      <div class="fw-semibold">Dealer system on the website: <span class="badge bg-{{ dealers_enabled() ? 'green' : 'secondary' }}-lt">{{ dealers_enabled() ? 'On' : 'Off' }}</span></div>
      <div class="text-secondary small">Covers Find a Dealer, Dealer Price, the dealer promise section and the dealer banners. Turning it off hides them; dealers stay saved here. The dealership application form always stays open.</div>
    </div>
    <form action="{{ route('admin.dealers.system') }}" method="POST" onsubmit="return confirm('{{ dealers_enabled() ? 'Hide the whole dealer system from the website?' : 'Show the dealer system on the website again?' }}')">
      @csrf
      <button class="btn {{ dealers_enabled() ? 'btn-outline-danger' : 'btn-success' }}">{{ dealers_enabled() ? 'Turn off' : 'Turn on' }}</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" class="d-flex gap-2" style="max-width:420px">
      <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search shop, district, area or phone">
      <button class="btn btn-outline-primary">Search</button>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Shop</th><th>District / Area</th><th>Mobile</th><th>Brands</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($dealers as $dealer)
          <tr>
            <td>
              <div class="fw-semibold">{{ $dealer->shop_name }}</div>
              @if($dealer->contact_name)<div class="text-secondary small">{{ $dealer->contact_name }}</div>@endif
            </td>
            <td>{{ $dealer->district }}@if($dealer->area)<div class="text-secondary small">{{ $dealer->area }}</div>@endif</td>
            <td class="text-nowrap">{{ $dealer->phone }}@if($dealer->phone_alt)<div class="text-secondary small">{{ $dealer->phone_alt }}</div>@endif</td>
            <td class="text-secondary">{{ $dealer->brands ?: '-' }}</td>
            <td><span class="badge bg-{{ $dealer->is_active ? 'green' : 'secondary' }}-lt">{{ $dealer->is_active ? 'Active' : 'Hidden' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.dealers.edit', $dealer) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.dealers.destroy', $dealer) }}" method="POST" onsubmit="return confirm('Delete this dealer?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">No dealers yet. Add the shops that stock your batteries.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $dealers->links() }}</div>
</div>
@endsection
