@extends('admin.layout')

@section('title', $customer->name)

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col">
      <h2 class="page-title">{{ $customer->name }}</h2>
      <div class="text-secondary">{{ $customer->phone }} — joined {{ $customer->created_at->format('d M Y, h:i A') }}</div>
    </div>
    <div class="col-auto"><a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Back</a></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Orders ({{ $customer->orders->count() }})</h3></div>
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Invoice</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        @forelse($customer->orders as $order)
          <tr>
            <td><a href="{{ route('admin.orders.show', $order) }}" class="badge bg-blue-lt">{{ $order->invoice_no }}</a></td>
            <td class="fw-bold text-success">{{ bdt($order->total) }}</td>
            <td><span class="badge bg-{{ $order->status_color }}-lt">{{ ucfirst($order->status) }}</span></td>
            <td class="text-secondary">{{ $order->created_at->format('d M Y, h:i A') }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-secondary py-4">No orders</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
