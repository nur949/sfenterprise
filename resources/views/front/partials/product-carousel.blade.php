{{-- Horizontal product rail. Params: $products, $id, $label. The enclosing section carries x-data="rail". --}}
<div class="rail" id="{{ $id }}" x-ref="track" @scroll.passive="update" role="region" aria-label="{{ $label ?? 'Products' }}" tabindex="0">
  @foreach($products as $product)
    @include('front.partials.product-card', ['product' => $product])
  @endforeach
</div>
