<div class="sf-arrows" aria-controls="{{ $for }}">
  <button type="button" @click="prev" :disabled="atStart" aria-label="Scroll back">{!! icon('chevron-left', 18) !!}</button>
  <button type="button" @click="next" :disabled="atEnd" aria-label="Scroll forward">{!! icon('chevron-right', 18) !!}</button>
</div>
