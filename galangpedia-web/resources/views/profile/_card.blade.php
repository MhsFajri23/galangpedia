{{-- Kartu profil. Dipakai di profile/show dan profile/edit. --}}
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
          $px = round($idx / ($n - 1) * 150, 1);
          $py = round(32 - (($v - $vmin) / $span) * 28, 1);
          $pts[] = $px . ',' . $py;
          $sparkLast = [$px, $py];
      }
      $sparkPts = implode(' ', $pts);
  }
@endphp

<div class="pc">
  <div class="pc-in">
    @if ($hero)
      <div class="pc-glow" style="background-image:url('{{ $art }}')"></div>
      <img class="pc-art" src="{{ $art }}" alt="" onerror="this.style.display='none'">
    @endif

    <div class="pc-body">
      <div class="pc-head">
        <span class="pc-ava">
          @if ($hero)<img src="{{ $art }}" alt="" onerror="this.style.visibility='hidden'">@endif
        </span>
        <div style="min-width:0">
          <div class="pc-name">{{ $owner->username }}</div>
          <div class="pc-tag">{{ $profile && $profile->tagline ? $profile->tagline : 'Pemain MLBBpedia' }}</div>
        </div>
      </div>

      <div class="pc-pills">
        <span>★ {{ $favCount }} hero favorit</span>
        <span>♥ {{ $totalVotes }} vote untuk build</span>
        <span>Bergabung {{ optional($owner->created_at)->format('M Y') }}</span>
      </div>

      @if ($hero)
        <div class="pc-panel">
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
            <svg class="pc-spark" viewBox="0 0 150 36" preserveAspectRatio="none" role="img" aria-label="Grafik perkembangan win rate">
              <polyline points="{{ $sparkPts }}" fill="none" stroke="#ffd35c" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
            </svg>
            <div class="pc-spark-cap">{{ $logs->count() }} catatan win rate</div>
          @elseif (! $latest)
            <div class="pc-hint mt-2">Belum ada catatan win rate untuk hero ini.</div>
          @endif
        </div>

        <div class="pc-panel">
          <div class="pc-ptitle">Build {{ $hero->name }}</div>
          @if ($build)
            <div class="pc-btitle">{{ $build->title }} <span style="opacity:.7;font-weight:400">· ♥ {{ $build->votes_count }}</span></div>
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
        </div>
      @else
        <div class="pc-panel pc-empty">Belum memilih hero utama.</div>
      @endif
    </div>
  </div>
</div>
