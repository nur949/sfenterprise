@extends('admin.layout')

@section('title', 'Coupons')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col"><h2 class="page-title">Coupons</h2></div>
    <div class="col-auto"><a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">Add Coupon</a></div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Code</th><th>Discount</th><th>Min Order</th><th>Expires</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($coupons as $coupon)
          <tr>
            <td><span class="badge bg-purple-lt fs-5">{{ $coupon->code }}</span></td>
            <td>{{ $coupon->type === 'percent' ? $coupon->value.'%' : bdt($coupon->value) }}</td>
            <td>{{ bdt($coupon->min_order) }}</td>
            <td class="text-secondary">{{ $coupon->expires_at?->format('d M Y') ?? 'No expiry' }}</td>
            <td><span class="badge bg-{{ $coupon->is_active ? 'green' : 'secondary' }}-lt">{{ $coupon->is_active ? 'Active' : 'Inactive' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Delete coupon?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">No coupons</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $coupons->links() }}</div>
</div>
@endsection
