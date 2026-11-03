@extends('front.layout')

@section('title', $q !== '' ? 'Search: '.$q : 'All batteries')

@section('content')
<div class="container-xl container">
  <header style="padding:28px 0 22px;border-bottom:1px solid var(--line);margin-bottom:24px">
    <h1 class="sf-h2" style="font-size:clamp(32px,4vw,44px)">{{ $q !== '' ? 'Results for "'.$q.'"' : 'All batteries' }}</h1>
    <p class="text-muted mb-0 mt-2">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('battery', $products->total()) }} found</p>
  </header>
  @if($products->isEmpty())
    <div class="sf-empty">
      {!! icon('search', 44) !!}
      <h2>No batteries matched</h2>
      <p>Try the model code printed on your old battery, for example NS70 or HPD-200.</p>
      <a href="{{ route('categories') }}" class="btn-sf dark">Browse by use</a>
    </div>
  @else
    <div class="pgrid">
      @foreach($products as $product)
        @include('front.partials.product-card', ['product' => $product])
      @endforeach
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
  @endif
</div>
@endsection
