@if ($summary['total'])
  <div class="jk-rsum">
    <div class="jk-rsum-score">
      <div class="big">{{ number_format($summary['average'], 1, ',', '.') }}</div>
      @include('joki.partials.stars', ['value' => $summary['average']])
      <div class="jk-hint">dari 5 · {{ number_format($summary['total'], 0, ',', '.') }} ulasan</div>
    </div>
    <div class="jk-rsum-bars">
      @foreach ($summary['bars'] as $star => $b)
        <div class="jk-rbar">
          <span>{{ $star }} ★</span>
          <div class="jk-bar" role="img" aria-label="{{ $b['count'] }} ulasan bintang {{ $star }}"><i style="width:{{ $b['percent'] }}%"></i></div>
          <span class="n">{{ $b['count'] }}</span>
        </div>
      @endforeach
    </div>
  </div>
@endif
