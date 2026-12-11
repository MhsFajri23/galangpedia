@extends('layouts.player')
@section('title', 'Leaderboard pemain — MLBBpedia')

@section('content')
@php
  $baseQuery = request()->except('sort', 'page');
  $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
  $showPodium = $rows->onFirstPage() && $rows->count() > 0;
  $podium = $showPodium ? $rows->getCollection()->take(3)->values() : collect();
  $rest   = $showPodium ? $rows->getCollection()->slice(3)->values() : $rows->getCollection();
  $restStart = $showPodium ? $rows->firstItem() + 3 : $rows->firstItem();
  $sorts = ['winrate' => 'Win rate', 'matches' => 'Jumlah match', 'votes' => 'Vote build'];
@endphp

<div class="pl-top">
  <section class="pl-banner">
    <span class="tag">Peringkat pemain</span>
    <h1>Siapa raja hero di MLBBpedia?</h1>
    <p>Hero utama, win rate, dan build dari pemain lain. Klik sebuah kartu untuk membuka profilnya.</p>
    <div class="acts">
      @auth
        <a href="{{ route('profile.edit') }}" class="btn-n btn-sun">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Atur kartu profilku
        </a>
      @else
        <a href="{{ route('login') }}" class="btn-n btn-sun">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>Masuk untuk ikut tampil
        </a>
      @endauth
      <a href="{{ route('builds.index') }}" class="btn-n">Lihat build</a>
    </div>
  </section>

  <aside class="pl-side" aria-label="Cara tampil di leaderboard">
    <span class="live"><i></i>{{ number_format($rows->total()) }} pemain terdaftar</span>
    <div class="pl-feat">
      <span class="tile" style="--c:var(--sun)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1 6.2-5.5-2.9-5.5 2.9 1-6.2L3 9.6l6.2-.9z"/></svg></span>
      <div><b>Pilih hero utama</b><small>Diambil dari daftar hero favoritmu.</small></div>
    </div>
    <div class="pl-feat">
      <span class="tile" style="--c:var(--mint)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg></span>
      <div><b>Win rate terbaru</b><small>Dari catatan win rate hero itu.</small></div>
    </div>
    <div class="pl-feat">
      <span class="tile" style="--c:var(--bubble)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4z"/></svg></span>
      <div><b>Build &amp; vote</b><small>Build untuk hero itu ikut tampil.</small></div>
    </div>
  </aside>
</div>

<form method="GET" class="pl-filter">
  <input type="hidden" name="sort" value="{{ $sort }}">
  <div class="pl-seg" role="group" aria-label="Urutkan">
    @foreach ($sorts as $key => $label)
      <a class="{{ $sort === $key ? 'on' : '' }}" href="{{ route('leaderboard.index', $baseQuery + ['sort' => $key]) }}" @if ($sort === $key) aria-current="true" @endif>{{ $label }}</a>
    @endforeach
  </div>

  <select name="hero" class="pl-sel" aria-label="Filter hero" onchange="this.form.submit()">
    <option value="">Semua hero</option>
    @foreach ($heroOptions as $h)
      <option value="{{ $h->id }}" {{ (int) $heroId === (int) $h->id ? 'selected' : '' }}>{{ $h->name }}</option>
    @endforeach
  </select>

  <select name="min" class="pl-sel" aria-label="Minimal pertandingan" onchange="this.form.submit()">
    @foreach ([0 => 'Semua jumlah match', 20 => 'Minimal 20 match', 50 => 'Minimal 50 match', 100 => 'Minimal 100 match'] as $val => $label)
      <option value="{{ $val }}" {{ $min === $val ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
  </select>

  <span class="total">{{ number_format($rows->total()) }} pemain</span>
</form>

@if ($rows->isEmpty())
  <div class="pl-empty">
    Belum ada pemain yang cocok dengan filter ini.
    @auth Jadilah yang pertama: <a href="{{ route('profile.edit') }}">atur kartu profilmu</a>.@endauth
  </div>
@endif

{{-- ===== Podium 3 teratas ===== --}}
@if ($podium->isNotEmpty())
  <div class="pl-podium">
    @foreach ($podium as $i => $r)
      @php
        $rank = $rows->firstItem() + $i;
        $ids  = json_decode($r->build_items ?? '[]', true) ?: [];
        $mine = auth()->check() && (int) auth()->id() === (int) $r->user_id;
        $wr   = $r->win_rate !== null ? (float) $r->win_rate : null;
      @endphp
      <article class="pl-pod p{{ $rank }} {{ $mine ? 'mine' : '' }}">
        <div class="top">
          <span class="medal">#{{ $rank }}</span>
          <span class="lbl">{{ [1 => 'Juara 1', 2 => 'Juara 2', 3 => 'Juara 3'][$rank] ?? '' }}</span>
          @if ($mine)<span class="chip" style="--c:var(--grape);color:#fff">kamu</span>@endif
        </div>
        <div class="art"><img src="{{ asset($r->hero_img) }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></div>
        <div class="info">
          <div class="pl-name"><a href="{{ route('players.show', $r->user_id) }}">{{ $r->username }}</a></div>
          <div class="pl-sub">{{ $r->hero_name }} · {{ $r->hero_role }}@if ($r->tagline) · {{ $r->tagline }}@endif</div>
          @if ($wr !== null)
            <div class="pl-wr"><span class="big {{ $wr >= 60 ? 'hi' : '' }}">{{ $fmt($wr) }}%</span><small>{{ number_format($r->matches) }} match</small></div>
            <div class="pl-bar" aria-hidden="true"><i style="width:{{ max(2, min(100, $wr)) }}%"></i></div>
          @else
            <div class="pl-sub" style="font-weight:800">Belum ada win rate</div>
          @endif
          <div class="pl-items">
            @forelse ($ids as $iid)
              @php $it = $itemMap->get($iid); @endphp
              <span class="pl-it" title="{{ $it ? $it->name : 'Item' }}">@if ($it)<img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" loading="lazy" onerror="this.style.visibility='hidden'">@endif</span>
            @empty
              <span class="pl-note">Belum menyusun build.</span>
            @endforelse
          </div>
          @if ($r->build_title)<div class="pl-note">{{ $r->build_title }} · ♥ {{ $r->votes }}</div>@endif
        </div>
      </article>
    @endforeach
  </div>
@endif

{{-- ===== Peringkat berikutnya ===== --}}
@foreach ($rest as $i => $r)
  @php
    $rank = $restStart + $i;
    $ids  = json_decode($r->build_items ?? '[]', true) ?: [];
    $mine = auth()->check() && (int) auth()->id() === (int) $r->user_id;
    $wr   = $r->win_rate !== null ? (float) $r->win_rate : null;
  @endphp
  <article class="pl-row {{ $mine ? 'mine' : '' }}">
    <span class="pl-rank">{{ $rank }}</span>
    <span class="pl-thumb"><img src="{{ asset($r->hero_img) }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></span>

    <div class="who">
      <div class="pl-name">
        <a href="{{ route('players.show', $r->user_id) }}" style="position:static">{{ $r->username }}</a>
        @if ($mine)<span class="chip" style="--c:var(--grape);color:#fff;font-family:'Public Sans',sans-serif;letter-spacing:0">kamu</span>@endif
      </div>
      <div class="pl-sub">{{ $r->hero_name }} · {{ $r->hero_role }}@if ($r->tagline) · {{ $r->tagline }}@endif</div>
    </div>

    <div class="wr">
      @if ($wr !== null)
        <div class="pl-wr"><span class="big {{ $wr >= 60 ? 'hi' : '' }}">{{ $fmt($wr) }}%</span><small>{{ number_format($r->matches) }} match</small></div>
        <div class="pl-bar" aria-hidden="true"><i style="width:{{ max(2, min(100, $wr)) }}%"></i></div>
      @else
        <span class="none">Belum ada win rate</span>
      @endif
    </div>

    <div class="bld">
      <div class="pl-items">
        @forelse ($ids as $iid)
          @php $it = $itemMap->get($iid); @endphp
          <span class="pl-it" title="{{ $it ? $it->name : 'Item' }}">@if ($it)<img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" loading="lazy" onerror="this.style.visibility='hidden'">@endif</span>
        @empty
          <span class="pl-note">Belum menyusun build untuk hero ini.</span>
        @endforelse
      </div>
      @if ($r->build_title)<div class="pl-note">{{ $r->build_title }} · ♥ {{ $r->votes }}</div>@endif
    </div>
  </article>
@endforeach

@include('partials.pager', ['p' => $rows])
@endsection
