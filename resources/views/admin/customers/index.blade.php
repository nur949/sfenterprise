@extends('admin.layout')

@section('title', 'Customers')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col"><h2 class="page-title">Customers</h2></div>
    <div class="col-auto">
      <form class="d-flex gap-2">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Name or phone">
        <button class="btn btn-primary">Search</button>
      </form>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Name</th><th>Phone</th><th>Address</th><th>Orders</th><th>Joined</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($customers as $customer)
          <tr>
            <td><a href="{{ route('admin.customers.show', $customer) }}">{{ $customer->name }}</a></td>
            <td>{{ $customer->phone }}</td>
            <td class="text-secondary">{{ Str::limit($customer->address, 40) }}</td>
            <td>{{ $customer->orders_count }}</td>
            <td class="text-secondary">{{ $customer->created_at->format('d M Y, h:i A') }}</td>
            <td><span class="badge bg-{{ $customer->status === 'active' ? 'green' : 'red' }}-lt">{{ $customer->status }}</span></td>
            <td>
              <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-{{ $customer->status === 'active' ? 'danger' : 'success' }}">
                  {{ $customer->status === 'active' ? 'Block' : 'Unblock' }}
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-secondary py-4">No customers</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $customers->links() }}</div>
</div>
@endsection
