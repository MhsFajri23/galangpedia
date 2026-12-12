@extends('layouts.admin')
@section('title', 'Dashboard admin')
@section('crumb', 'Dashboard')

@section('content')
@php
  $icons = [
    'users'  => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    'sword'  => '<path d="M14.5 17.5 3 6V3h3l11.5 11.5M13 19l6-6M16 16l4 4M19 21l2-2"/>',
    'trophy' => '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4zM17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/>',
    'star'   => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1 6.2-5.5-2.9-5.5 2.9 1-6.2L3 9.6l6.2-.9z"/>',
    'chart'  => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
  ];
  $cards = [
    ['Pengguna', $stats['users'], $stats['new_users'].' baru dalam 7 hari', 'users', 'var(--mint)'],
    ['Admin', $stats['admins'], 'dari '.$stats['users'].' akun', 'shield', 'var(--bubble)'],
    ['Hero', $stats['heroes'], $stats['items'].' item tersedia', 'sword', 'var(--sky)'],
    ['Build di leaderboard', $stats['builds'], $stats['votes'].' vote', 'trophy', 'var(--sun)'],
    ['Hero favorit', $stats['favorites'], 'total tanda bintang', 'star', 'var(--bubble)'],
    ['Catatan win rate', $stats['winrates'], 'dari semua pengguna', 'chart', 'var(--mint)'],
  ];
  $maxFav = max(1, (int) ($topHeroes->first()->total ?? 1));
@endphp

<section class="a-hero">
  <div>
    <span class="badge-live"><i></i>Panel admin aktif</span>
    <h1>Halo, {{ auth()->user()->username }}!</h1>
    <p>Ringkasan aktivitas pengguna, plus tempat mengelola hero, item, akun, build, dan pesanan joki.</p>
  </div>
  <div class="acts">
    <a class="btn-n btn-grape" href="{{ route('admin.heroes.index') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['sword'] !!}</svg>Kelola hero
    </a>
    <a class="btn-n btn-sun" href="{{ route('admin.items.index') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21 8-9-5-9 5v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>Kelola item
    </a>
    <a class="btn-n" href="{{ route('admin.joki.index') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['trophy'] !!}</svg>Pesanan joki
    </a>
  </div>
</section>

<div class="a-stats">
  @foreach ($cards as [$label, $num, $sub, $ic, $color])
    <div class="a-stat">
      <span class="a-tile" style="--c:{{ $color }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$ic] !!}</svg></span>
      <div>
        <div class="lbl">{{ $label }}</div>
        <div class="num">{{ number_format($num) }}</div>
        <div class="sub">{{ $sub }}</div>
      </div>
    </div>
  @endforeach
</div>

<div class="a-grid2">
  <section class="a-panel">
    <div class="a-ph" style="--c:var(--sun)">
      <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['star'] !!}</svg>
      <h2>Hero paling difavoritkan</h2>
    </div>
    @if ($topHeroes->isEmpty())
      <div class="a-empty">Belum ada hero yang difavoritkan.</div>
    @else
      <ol class="a-rank">
        @foreach ($topHeroes as $i => $h)
          <li>
            <span class="a-pos">{{ $i + 1 }}</span>
            <span class="a-portrait sm" data-i="{{ mb_strtoupper(mb_substr($h->name, 0, 1)) }}"><img src="{{ asset($h->image_url) }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></span>
            <div class="grow">
              <div class="name">{{ $h->name }}</div>
              <div class="a-bar" aria-hidden="true"><i style="width:{{ round($h->total / $maxFav * 100) }}%"></i></div>
            </div>
            <span class="a-chip">{{ $h->total }} favorit</span>
          </li>
        @endforeach
      </ol>
    @endif
  </section>

  <section class="a-panel">
    <div class="a-ph" style="--c:var(--bubble)">
      <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['trophy'] !!}</svg>
      <h2>Build teratas</h2>
    </div>
    @if ($topBuilds->isEmpty())
      <div class="a-empty">Belum ada build yang dikirim.</div>
    @else
      <ol class="a-rank">
        @foreach ($topBuilds as $i => $b)
          <li>
            <span class="a-pos">{{ $i + 1 }}</span>
            <div class="grow">
              <div class="name">{{ $b->title }}</div>
              <div class="meta">{{ $b->hero->name ?? '—' }} · {{ $b->user->username ?? '—' }}</div>
            </div>
            <span class="a-chip" style="--c:var(--rose)">♥ {{ $b->votes_count }}</span>
          </li>
        @endforeach
      </ol>
    @endif
  </section>
</div>

{{-- ============ Pengguna ============ --}}
<section class="a-panel" id="pengguna">
  <div class="a-ph" style="--c:var(--mint)">
    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['users'] !!}</svg>
    <h2>Pengguna</h2>
    <span class="count">{{ number_format($users->total()) }} akun</span>
  </div>
  <div class="a-table-wrap">
    <table class="a-table stack">
      <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Daftar</th><th class="end"><span class="sr">Aksi</span></th></tr></thead>
      <tbody>
      @foreach ($users as $u)
        @php $self = (int) $u->id === (int) auth()->id(); @endphp
        <tr>
          <td class="lead" data-label="">
            <div class="a-uname">
              <span class="a-ini role-{{ $u->role }}" aria-hidden="true">{{ strtoupper(mb_substr($u->username, 0, 1)) }}</span>
              {{ $u->username }}
              @if ($self)<span class="a-chip" style="--c:var(--sun)">kamu</span>@endif
            </div>
          </td>
          <td class="brk" data-label="Email">{{ $u->email }}</td>
          <td data-label="Role">
            @if ($self)
              <span class="a-chip role-{{ $u->role }}">{{ $u->role }}</span>
            @else
              <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="a-inline">
                @csrf @method('PATCH')
                <select name="role" class="a-select" aria-label="Role {{ $u->username }}">
                  @foreach ($roles as $r)<option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>@endforeach
                </select>
                <button class="btn-n btn-sm">Simpan</button>
              </form>
            @endif
          </td>
          <td class="muted" data-label="Daftar">{{ optional($u->created_at)->format('d M Y') }}</td>
          <td class="end act">
            @unless ($self)
              <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="a-inline" style="justify-content:flex-end"
                    onsubmit="return confirm('Hapus akun ini beserta build, favorit, dan catatannya?')">
                @csrf @method('DELETE')
                <button class="btn-n btn-sm btn-danger" aria-label="Hapus akun {{ $u->username }}">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Hapus
                </button>
              </form>
            @endunless
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  @include('admin.partials.pager', ['p' => $users, 'frag' => 'pengguna'])
</section>

{{-- ============ Build ============ --}}
<section class="a-panel" id="build">
  <div class="a-ph" style="--c:var(--sky)">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14.7 6.3 3 3M4 20l4.5-1 10.3-10.3a2.1 2.1 0 0 0-3-3L5.5 16 4 20z"/></svg>
    <h2>Moderasi build</h2>
    <span class="count">{{ number_format($builds->total()) }} build</span>
  </div>
  <div class="a-table-wrap">
    <table class="a-table stack">
      <thead><tr><th>Nama build</th><th>Hero</th><th>Pengirim</th><th class="end">Vote</th><th class="end"><span class="sr">Aksi</span></th></tr></thead>
      <tbody>
      @forelse ($builds as $b)
        <tr>
          <td class="brk lead" data-label="" style="font-weight:800">{{ $b->title }}</td>
          <td data-label="Hero">{{ $b->hero->name ?? '—' }}</td>
          <td class="muted" data-label="Pengirim">{{ $b->user->username ?? '—' }}</td>
          <td class="end" data-label="Vote"><span class="a-chip" style="--c:var(--rose)">♥ {{ $b->votes_count }}</span></td>
          <td class="end act">
            <form method="POST" action="{{ route('builds.destroy', $b) }}" class="a-inline" style="justify-content:flex-end" onsubmit="return confirm('Hapus build ini?')">
              @csrf @method('DELETE')
              <button class="btn-n btn-sm btn-danger" aria-label="Hapus build {{ $b->title }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>Hapus
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="a-empty">Belum ada build.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @include('admin.partials.pager', ['p' => $builds, 'frag' => 'build'])
</section>
@endsection
