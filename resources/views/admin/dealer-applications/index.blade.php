@extends('admin.layout')

@section('title', 'Dealership Applications')

@section('content')
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <h2 class="page-title">Dealership Applications</h2>
      <div class="text-secondary">Sent from the <a href="{{ route('dealership.apply') }}" target="_blank" rel="noopener">online dealership form</a>. @unless(\App\Support\MailSettings::configured())<a href="{{ route('admin.settings', 'mail') }}">Set up mail</a> to get an email for each one.@endunless</div>
    </div>
    <div class="col-auto"><a href="{{ route('admin.dealers.index') }}" class="btn btn-outline-primary">Dealer list</a></div>
  </div>
</div>

<div class="card">
  <div class="card-body border-bottom py-3">
    <form method="GET" class="row g-2">
      <div class="col-md-6"><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Business, owner, mobile or address"></div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">All statuses</option>
          @foreach(\App\Enums\DealerApplicationStatus::cases() as $s)<option value="{{ $s->value }}" @selected($status === $s)>{{ $s->label() }} ({{ $counts[$s->value] ?? 0 }})</option>@endforeach
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Business</th><th>Owner</th><th>Received</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($applications as $a)
          <tr>
            <td><a href="{{ route('admin.dealer-applications.show', $a) }}" class="fw-semibold">{{ $a->business_name }}</a><div class="text-secondary small text-truncate" style="max-width:320px">{{ $a->business_address }}</div></td>
            <td>{{ $a->owner_name }}<div class="text-secondary small">{{ $a->phone }}</div></td>
            <td class="text-secondary text-nowrap">{{ $a->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</td>
            <td><span class="badge bg-{{ $a->status->color() }}-lt">{{ $a->status->label() }}</span></td>
            <td><a href="{{ route('admin.dealer-applications.show', $a) }}" class="btn btn-sm btn-outline-primary">View</a></td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-secondary py-4">No dealership applications yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $applications->links() }}</div>
</div>
@endsection
