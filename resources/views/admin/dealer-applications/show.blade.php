@extends('admin.layout')

@section('title', 'Dealership: '.$application->business_name)

@section('content')
@php
  $a = $application;
  $sections = [
      'Business' => [
          'Business name' => $a->business_name,
          'Address' => $a->business_address,
          'Owner' => $a->owner_name,
          'Mobile' => $a->phone,
          'Battery business experience' => $a->experience,
          'Dealer of other brands' => $a->other_brands ?: 'None',
          'SF dealer nearby' => $a->has_nearby_dealer ? 'Yes'.($a->nearby_dealer_location ? ': '.$a->nearby_dealer_location : '') : 'No',
      ],
      'Bank' => [
          'Bank' => $a->bank_name,
          'Branch' => $a->bank_branch,
          'Account name' => $a->account_name,
          'Account number' => $a->account_number,
          'Routing number' => $a->routing_number ?: 'Not given',
      ],
  ];
@endphp
<div class="page-header mb-3">
  <div class="row align-items-center g-2">
    <div class="col">
      <div class="page-pretitle"><a href="{{ route('admin.dealer-applications.index') }}">Dealership Applications</a></div>
      <h2 class="page-title">{{ $a->business_name }}</h2>
      <div class="text-secondary">Received {{ $a->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}</div>
    </div>
    <div class="col-auto"><a href="tel:{{ preg_replace('/[^\d+]/', '', $a->phone) }}" class="btn btn-primary">Call {{ $a->phone }}</a></div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    @foreach($sections as $title => $rows)
      <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">{{ $title }}</h3></div>
        <div class="card-body">
          <dl class="row mb-0">
            @foreach($rows as $label => $value)
              <dt class="col-sm-4 text-secondary fw-normal">{{ $label }}</dt>
              <dd class="col-sm-8 text-break">{{ $value }}</dd>
            @endforeach
          </dl>
        </div>
      </div>
    @endforeach

    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Nominees</h3></div>
      <div class="table-responsive">
        <table class="table table-vcenter card-table">
          <thead><tr><th>Name</th><th>Mobile</th><th>Address</th></tr></thead>
          <tbody>
            @foreach($a->nominees() as $nominee)
              <tr>
                <td>{{ $nominee['name'] }}</td>
                <td class="text-nowrap"><a href="tel:{{ preg_replace('/[^\d+]/', '', $nominee['phone']) }}">{{ $nominee['phone'] }}</a></td>
                <td>{{ $nominee['address'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Documents</h3></div>
      <div class="card-body">
        <div class="row g-3">
          @foreach(\App\Models\DealerApplication::FILES as $column => $label)
            @php $url = route('admin.dealer-applications.file', [$a, str_replace('_path', '', $column)]); @endphp
            <div class="col-sm-4">
              <div class="text-secondary small mb-1">{{ $label }}</div>
              @if($a->isImage($column))
                <a href="{{ $url }}" target="_blank" rel="noopener"><img src="{{ $url }}" alt="{{ $label }}" class="img-fluid rounded border" style="max-height:220px;object-fit:contain" loading="lazy"></a>
              @else
                <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-outline-secondary w-100">Open PDF</a>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Status</h3></div>
      <div class="card-body">
        <form action="{{ route('admin.dealer-applications.update', $a) }}" method="POST" class="d-flex gap-2">
          @csrf @method('PUT')
          <select name="status" class="form-select" aria-label="Status">
            @foreach(\App\Enums\DealerApplicationStatus::cases() as $s)<option value="{{ $s->value }}" @selected($a->status === $s)>{{ $s->label() }}</option>@endforeach
          </select>
          <button class="btn btn-primary">Save</button>
        </form>
        <div class="text-secondary small mt-2">Approving does not add the shop to the public dealer list. Add it from <a href="{{ route('admin.dealers.create') }}">Dealers</a> when it is ready.</div>
      </div>
    </div>
    <form action="{{ route('admin.dealer-applications.destroy', $a) }}" method="POST" class="mt-3" onsubmit="return confirm('Delete this application with its photo, trade licence and NID?')">
      @csrf @method('DELETE')
      <button class="btn btn-outline-danger w-100">Delete application</button>
    </form>
  </div>
</div>
@endsection
