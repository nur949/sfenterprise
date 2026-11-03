@extends('admin.layout')

@section('title', 'Reviews')

@section('content')
<div class="page-header mb-3">
  <h2 class="page-title">Reviews</h2>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table">
      <thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Comment</th><th>Date</th><th>Status</th><th class="w-1"></th></tr></thead>
      <tbody>
        @forelse($reviews as $review)
          <tr>
            <td>
              @if($review->product)
                <a href="{{ route('product', $review->product->slug) }}" target="_blank">{{ Str::limit($review->product->name, 30) }}</a>
              @else — @endif
            </td>
            <td>{{ $review->customer_name }}</td>
            <td><span class="badge bg-yellow-lt">{{ $review->rating }} / 5</span></td>
            <td class="text-secondary" style="max-width:280px">{{ Str::limit($review->comment, 80) }}</td>
            <td class="text-secondary">{{ $review->created_at->format('d M Y, h:i A') }}</td>
            <td><span class="badge bg-{{ $review->is_approved ? 'green' : 'orange' }}-lt">{{ $review->is_approved ? 'Approved' : 'Pending' }}</span></td>
            <td>
              <div class="btn-list flex-nowrap">
                <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-outline-{{ $review->is_approved ? 'warning' : 'success' }}">
                    {{ $review->is_approved ? 'Unapprove' : 'Approve' }}
                  </button>
                </form>
                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete review?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-secondary py-4">No reviews</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">{{ $reviews->links() }}</div>
</div>
@endsection
