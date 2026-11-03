@extends('admin.layout')

@section('title', 'Order '.$order->invoice_no)

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center">
    <div class="col">
      <h2 class="page-title">Order #{{ $order->invoice_no }}</h2>
      <div class="text-secondary">{{ $order->created_at->format('d M Y, h:i A') }}</div>
    </div>
    <div class="col-auto btn-list">
      @if(auth()->user()->hasPerm('orders-invoice-print'))
        <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-outline-primary">Print Invoice</a>
      @endif
      <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
  </div>
</div>

<div class="row row-cards">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Items</h3></div>
      <div class="table-responsive">
        <table class="table card-table">
          <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th class="text-end">Total</th></tr></thead>
          <tbody>
            @foreach($order->items as $item)
              <tr>
                <td>
                  @if($item->product)
                    <a href="{{ route('product', $item->product->slug) }}" target="_blank">{{ $item->product_name }}</a>
                  @else
                    {{ $item->product_name }}
                  @endif
                </td>
                <td>{{ bdt($item->price) }}</td>
                <td>{{ $item->qty }}</td>
                <td class="text-end">{{ bdt($item->total) }}</td>
              </tr>
            @endforeach
            <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end">{{ bdt($order->subtotal) }}</td></tr>
            <tr><td colspan="3" class="text-end">Delivery ({{ $order->delivery_area === 'inside' ? 'Inside Dhaka' : 'Outside Dhaka' }})</td><td class="text-end">{{ bdt($order->delivery_charge) }}</td></tr>
            @if($order->discount > 0)
              <tr><td colspan="3" class="text-end text-success">Discount @if($order->coupon_code)({{ $order->coupon_code }})@endif</td><td class="text-end text-success">-{{ bdt($order->discount) }}</td></tr>
            @endif
            <tr class="fw-bold"><td colspan="3" class="text-end">Total</td><td class="text-end">{{ bdt($order->total) }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Status</h3></div>
      <div class="card-body">
        <span class="badge bg-{{ $order->status_color }}-lt fs-4 mb-3">{{ ucfirst($order->status) }}</span>
        @if(auth()->user()->hasPerm('orders-status-change'))
          <form action="{{ route('admin.orders.status', $order) }}" method="POST">
            @csrf
            <div class="input-group">
              <select name="status" class="form-select">
                @foreach(\App\Models\Order::statuses() as $s)
                  <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
              </select>
              <button class="btn btn-primary">Update</button>
            </div>
          </form>
        @endif
      </div>
    </div>
    @if(auth()->user()->canSection('callcenter'))
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Assigned Agent</h3></div>
      <div class="card-body">
        @if($order->agent)
          <div class="mb-2"><span class="badge bg-indigo-lt fs-5">{{ $order->agent->name }}</span>
            <div class="text-secondary small mt-1">since {{ $order->assigned_at?->format('d M Y, h:i A') }}</div>
          </div>
        @endif
        <form action="{{ route('admin.call-center.assign-single', $order) }}" method="POST">
          @csrf
          <div class="input-group">
            <select name="agent_id" class="form-select">
              <option value="">Unassigned</option>
              @foreach(\App\Models\User::whereNotNull('role_id')->where('is_admin', false)->get() as $agentOption)
                <option value="{{ $agentOption->id }}" {{ $order->assigned_to === $agentOption->id ? 'selected' : '' }}>{{ $agentOption->name }}</option>
              @endforeach
            </select>
            <button class="btn btn-primary">Assign</button>
          </div>
        </form>
      </div>
    </div>
    @endif
    <div class="card">
      <div class="card-header"><h3 class="card-title">Customer</h3></div>
      <div class="card-body">
        <div class="mb-1"><strong>{{ $order->name }}</strong></div>
        <div class="mb-1"><a href="tel:{{ $order->phone }}">{{ $order->phone }}</a></div>
        <div class="text-secondary mb-2">{{ $order->address }}</div>
        <div class="mb-2">
          Payment: <strong>{{ $order->payment_method === 'bank' ? 'Online bank transfer' : 'Cash on delivery' }}</strong>
          @if($order->payment_reference)<div class="text-secondary small">Reference: {{ $order->payment_reference }}</div>@endif
        </div>
        @if($order->note)
          <div class="alert alert-info py-2 mb-2"><strong>Note:</strong> {{ $order->note }}</div>
        @endif
        <div class="text-secondary small">IP: {{ $order->ip ?? 'N/A' }}</div>
        <div class="text-secondary small" style="word-break:break-all">Device: {{ $order->device_id ?? 'N/A' }}</div>
        <div class="btn-list mt-2">
          @if($order->ip)
            <form action="{{ route('admin.blocks.store') }}" method="POST" onsubmit="return confirm('Block IP {{ $order->ip }}? All devices on this IP lose checkout access.')">
              @csrf
              <input type="hidden" name="type" value="ip">
              <input type="hidden" name="value" value="{{ $order->ip }}">
              <input type="hidden" name="reason" value="Blocked from order #{{ $order->invoice_no }}">
              <button class="btn btn-sm btn-outline-danger">Block IP</button>
            </form>
          @endif
          @if($order->device_id)
            <form action="{{ route('admin.blocks.store') }}" method="POST" onsubmit="return confirm('Block only this device? Other devices on the same IP keep access.')">
              @csrf
              <input type="hidden" name="type" value="device">
              <input type="hidden" name="value" value="{{ $order->device_id }}">
              <input type="hidden" name="reason" value="Blocked from order #{{ $order->invoice_no }}">
              <button class="btn btn-sm btn-outline-danger">Block Device</button>
            </form>
          @endif
        </div>
        @if($order->customer)
          <a href="{{ route('admin.customers.show', $order->customer) }}" class="btn btn-sm btn-outline-primary mt-2">Customer profile</a>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
