@extends('admin.layout')

@section('title', 'Order Status')

@section('content')
<div class="page-header mb-3"><h2 class="page-title">Site Settings</h2></div>
@include('admin.settings.partials.nav')

<div class="card" style="max-width:720px">
  <div class="card-header"><h3 class="card-title">Order Status</h3></div>
  <div class="card-body">
    <p class="text-secondary">Statuses shown in order dropdowns, filters and the sidebar. Drag order = list order. Existing orders keep their saved status even if removed here.</p>
    <form action="{{ route('admin.settings.update', 'order-status') }}" method="POST">
      @csrf
      <div id="statusList">
        @foreach(\App\Models\Order::statuses() as $status)
          <div class="input-group mb-2 status-row">
            <input type="text" name="statuses[]" value="{{ $status }}" class="form-control" required>
            <button type="button" class="btn btn-outline-danger" onclick="this.closest('.status-row').remove()">Remove</button>
          </div>
        @endforeach
      </div>
      <button type="button" class="btn btn-outline-secondary btn-sm mb-3" onclick="addStatus()">Add Status</button>
      <div>
        <button class="btn btn-primary">Save Statuses</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function addStatus(){
  const div = document.createElement('div');
  div.className = 'input-group mb-2 status-row';
  div.innerHTML = '<input type="text" name="statuses[]" class="form-control" placeholder="e.g. sended to courier" required>' +
    '<button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.status-row\').remove()">Remove</button>';
  document.getElementById('statusList').appendChild(div);
}
</script>
@endpush
@endsection
