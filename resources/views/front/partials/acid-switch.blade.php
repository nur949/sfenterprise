{{-- Per cart line: switch a battery between "with electrolyte" and "without electrolyte". Params: $item, $swap (region to refresh). --}}
@if($item['acid'] !== null)
  <form action="{{ route('cart.acid', $item['key']) }}" method="POST" class="acid-sw" x-data="ajaxForm" data-ajax="swap" data-swap="{{ $swap }}" @submit.prevent="send" :aria-busy="busyAttr">
    @csrf
    <span class="lbl" id="acid-{{ $item['key'] }}">Electrolyte</span>
    <span role="radiogroup" aria-labelledby="acid-{{ $item['key'] }}" class="opts">
      <label><input type="radio" name="acid" value="without" @change="auto" @checked(! $item['acid'])><span>Without</span></label>
      <label><input type="radio" name="acid" value="with" @change="auto" @checked($item['acid'])><span>With{{ ! empty($item['fill_price']) ? ' (+'.bdt($item['fill_price']).')' : '' }}</span></label>
    </span>
  </form>
@endif
