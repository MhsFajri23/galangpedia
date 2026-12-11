{{-- Kartu profil neobrutalism. Dipakai di profile/show dan profile/edit. --}}
@php
  $art  = $hero ? asset($hero->image_url) : null;
  $rate = $latest ? (float) $latest->win_rate : null;

  // garis kecil perkembangan win rate (SVG, dihitung di server)
  $sparkPts  = '';
  $sparkLast = [0, 0];
  if ($logs->count() > 1) {
      $vals = $logs->pluck('win_rate')->map(fn ($v) => (float) $v)->values();
      $vmin = $vals->min();
      $vmax = $vals->max();
      $span = max($vmax - $vmin, 1);
      $n    = $vals->count();
      $pts  = [];
      foreach ($vals as $idx => $v) {
          $px = round(4 + $idx / ($n - 1) * 142, 1);
          $py = round(32 - (($v - $vmin) / $span) * 26, 1);
          $pts[] = $px . ',' . $py;
          $sparkLast = [$px, $py];
      }
      $sparkPts = implode(' ', $pts);
  }
@endphp

<article class="pc">
  <header class="pc-cover">
    @if ($hero)<img class="pc-art" src="{{ $art }}" alt="" onerror="this.style.display='none'">@endif
    <span class="pc-ava">
      @if ($hero)<img src="{{ $art }}" alt="" onerror="this.style.visibility='hidden'">@else{{ strtoupper(mb_substr($owner->username, 0, 1)) }}@endif
    </span>
    <div class="pc-id">
      <div class="pc-name">{{ $owner->username }}</div>
      <span class="pc-tag">{{ $profile && $profile->tagline ? $profile->tagline : 'Pemain MLBBpedia' }}</span>
    </div>
  </header>

  <div class="pc-body">
    <div class="pc-pills">
      <span>★ {{ $favCount }} hero favorit</span>
      <span>♥ {{ $totalVotes }} vote untuk build</span>
      <span>Bergabung {{ optional($owner->created_at)->format('M Y') }}</span>
    </div>

    @if ($hero)
      <section class="pc-panel">
        <div class="pc-ptitle">Hero utama</div>
        <div class="pc-main">
          <span class="pc-ring"><img src="{{ $art }}" alt="{{ $hero->name }}" onerror="this.style.visibility='hidden'"></span>
          <div class="pc-stats">
            <div class="pc-hname">{{ $hero->name }}<small>{{ $hero->role }}</small></div>
            <div class="pc-row"><span>Pertandingan</span><b>{{ $latest ? number_format($latest->matches) : '—' }}</b></div>
            <div class="pc-row"><span>Win rate</span><b class="pc-wr">{{ $rate !== null ? rtrim(rtrim(number_format($rate, 2), '0'), '.') . '%' : '—' }}</b></div>
          </div>
        </div>
        @if ($sparkPts !== '')
          <svg class="pc-spark" viewBox="0 0 150 36" role="img" aria-label="Grafik perkembangan win rate">
            <polyline points="{{ $sparkPts }}" fill="none" stroke="#7C4DFF" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
            <circle cx="{{ $sparkLast[0] }}" cy="{{ $sparkLast[1] }}" r="3.2" fill="#FFD84A" stroke="#1A1530" stroke-width="1.6"/>
          </svg>
          <div class="pc-spark-cap">{{ $logs->count() }} catatan win rate</div>
        @elseif (! $latest)
          <div class="pc-hint" style="margin-top:10px">Belum ada catatan win rate untuk hero ini.</div>
        @endif
      </section>

      <section class="pc-panel">
        <div class="pc-ptitle">Build {{ $hero->name }}</div>
        @if ($build)
          <div class="pc-btitle">{{ $build->title }} <span>· ♥ {{ $build->votes_count }}</span></div>
          <div class="pc-items">
            @foreach (($build->items ?? []) as $iid)
              @php $it = $itemMap->get($iid); @endphp
              <span class="pc-it" title="{{ $it ? $it->name : 'Item' }}">
                @if ($it)<img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" onerror="this.style.visibility='hidden'">@endif
              </span>
            @endforeach
          </div>
          @if ($build->note)<div class="pc-note">{{ $build->note }}</div>@endif
        @else
          <div class="pc-hint">Belum menyusun build untuk hero ini.</div>
        @endif
      </section>
    @else
      <div class="pc-panel pc-empty">Belum memilih hero utama.</div>
    @endif
  </div>
</article>
