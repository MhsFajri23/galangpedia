@extends('layouts.app')
@section('title', 'Leaderboard pemain — MLBBpedia')

@section('content')
@php
  $baseQuery = request()->except('sort', 'page');
  $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
@endphp

<div class="d-flex flex-wrap align-items-end gap-2 mb-3">
  <div>
    <h1 class="h4 mb-0">Leaderboard pemain</h1>
    <div class="text-secondary small">Hero utama, win rate, dan build dari pemain lain. Klik nama untuk membuka kartu profilnya.</div>
  </div>
  @auth
    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary ms-auto">Atur kartu profilku</a>
  @else
    <a href="{{ route('login') }}" class="btn btn-sm btn-primary ms-auto">Masuk untuk ikut tampil</a>
  @endauth
</div>

<form method="GET" class="card mb-3">
  <div class="card-body d-flex flex-wrap gap-2 align-items-center">
    <input type="hidden" name="sort" value="{{ $sort }}">

    <div class="btn-group" role="group" aria-label="Urutkan">
      <a class="btn btn-sm {{ $sort === 'winrate' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('leaderboard.index', $baseQuery + ['sort' => 'winrate']) }}">Win rate</a>
      <a class="btn btn-sm {{ $sort === 'matches' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('leaderboard.index', $baseQuery + ['sort' => 'matches']) }}">Jumlah match</a>
      <a class="btn btn-sm {{ $sort === 'votes' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('leaderboard.index', $baseQuery + ['sort' => 'votes']) }}">Vote build</a>
    </div>

    <select name="hero" class="form-select form-select-sm" style="max-width:170px" aria-label="Filter hero" onchange="this.form.submit()">
      <option value="">Semua hero</option>
      @foreach ($heroOptions as $h)
        <option value="{{ $h->id }}" {{ (int) $heroId === (int) $h->id ? 'selected' : '' }}>{{ $h->name }}</option>
      @endforeach
    </select>

    <select name="min" class="form-select form-select-sm" style="max-width:190px" aria-label="Minimal pertandingan" onchange="this.form.submit()">
      @foreach ([0 => 'Semua jumlah match', 20 => 'Minimal 20 match', 50 => 'Minimal 50 match', 100 => 'Minimal 100 match'] as $val => $label)
        <option value="{{ $val }}" {{ $min === $val ? 'selected' : '' }}>{{ $label }}</option>
      @endforeach
    </select>

    <span class="ms-auto small text-secondary">{{ $rows->total() }} pemain</span>
  </div>
</form>

@forelse ($rows as $i => $r)
  @php
    $rank  = $rows->firstItem() + $i;
    $ids   = json_decode($r->build_items ?? '[]', true) ?: [];
    $mine  = auth()->check() && (int) auth()->id() === (int) $r->user_id;
    $wr    = $r->win_rate !== null ? (float) $r->win_rate : null;
  @endphp
  <div class="card mb-2 {{ $mine ? 'border-primary' : '' }}">
    <div class="card-body">
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <span class="rank {{ $rank <= 3 ? 'r' . $rank : '' }}">{{ $rank }}</span>
        <span class="ov s2"><img src="{{ asset($r->hero_img) }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></span>

        <div class="flex-grow-1" style="min-width:150px">
          <a href="{{ route('players.show', $r->user_id) }}" class="fw-semibold text-decoration-none stretched-link">{{ $r->username }}</a>
          @if ($mine)<span class="badge text-bg-primary ms-1">kamu</span>@endif
          <div class="small text-secondary">{{ $r->hero_name }} · {{ $r->hero_role }}@if ($r->tagline) · {{ $r->tagline }}@endif</div>
        </div>

        <div class="text-end" style="min-width:96px">
          @if ($wr !== null)
            <div class="fs-4 fw-bold lh-1 {{ $wr >= 60 ? 'text-success' : '' }}">{{ $fmt($wr) }}%</div>
            <div class="small text-secondary">{{ number_format($r->matches) }} match</div>
          @else
            <span class="small text-secondary">Belum ada win rate</span>
          @endif
        </div>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
        @forelse ($ids as $iid)
          @php $it = $itemMap->get($iid); @endphp
          <span class="it" title="{{ $it ? $it->name : 'Item' }}">
            @if ($it)<img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" loading="lazy" onerror="this.style.visibility='hidden'">@endif
          </span>
        @empty
          <span class="small text-secondary">Belum menyusun build untuk hero ini.</span>
        @endforelse
        @if ($r->build_title)
          <span class="small text-secondary ms-1">{{ $r->build_title }} · ♥ {{ $r->votes }}</span>
        @endif
      </div>
    </div>
  </div>
@empty
  <div class="card"><div class="card-body text-center text-secondary py-5">
    Belum ada pemain yang cocok dengan filter ini.
    @auth Jadilah yang pertama: <a href="{{ route('profile.edit') }}">atur kartu profilmu</a>.@endauth
  </div></div>
@endforelse

<div class="mt-3">{{ $rows->links() }}</div>
@endsection
