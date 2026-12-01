@extends('layouts.app')
@section('title', 'Dashboard admin — MLBBpedia')

@section('content')
<div class="mb-3">
  <h1 class="h4 mb-0">Dashboard admin</h1>
  <div class="text-secondary small">Ringkasan aktivitas pengguna dan pengelolaan akun serta build.</div>
</div>

@php
  $cards = [
    ['Pengguna', $stats['users'], $stats['new_users'].' baru dalam 7 hari'],
    ['Admin', $stats['admins'], 'dari '.$stats['users'].' akun'],
    ['Hero', $stats['heroes'], $stats['items'].' item tersedia'],
    ['Build di leaderboard', $stats['builds'], $stats['votes'].' vote'],
    ['Hero favorit', $stats['favorites'], 'total tanda bintang'],
    ['Catatan win rate', $stats['winrates'], 'dari semua pengguna'],
  ];
@endphp
<div class="row row-cols-2 row-cols-md-3 g-2 mb-3">
  @foreach ($cards as [$label, $num, $sub])
    <div class="col"><div class="card h-100"><div class="card-body">
      <div class="small text-secondary mb-1">{{ $label }}</div>
      <div class="stat-num">{{ number_format($num) }}</div>
      <div class="small text-secondary mt-1">{{ $sub }}</div>
    </div></div></div>
  @endforeach
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header fw-semibold">Hero paling difavoritkan</div>
      <ul class="list-group list-group-flush">
        @php $maxFav = max(1, (int) ($topHeroes->first()->total ?? 1)); @endphp
        @forelse ($topHeroes as $h)
          <li class="list-group-item">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="ov s1"><img src="{{ asset($h->image_url) }}" alt="" onerror="this.style.visibility='hidden'"></span>
              <span class="flex-grow-1">{{ $h->name }}</span>
              <span class="small text-secondary">{{ $h->total }} favorit</span>
            </div>
            <div class="progress" style="height:6px"><div class="progress-bar bg-warning" style="width:{{ round($h->total / $maxFav * 100) }}%"></div></div>
          </li>
        @empty
          <li class="list-group-item text-secondary small">Belum ada hero yang difavoritkan.</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header fw-semibold">Build teratas</div>
      <ul class="list-group list-group-flush">
        @forelse ($topBuilds as $b)
          <li class="list-group-item d-flex align-items-center gap-2">
            <div class="flex-grow-1" style="min-width:0">
              <div class="text-truncate">{{ $b->title }}</div>
              <div class="small text-secondary">{{ $b->hero->name ?? '—' }} · {{ $b->user->username ?? '—' }}</div>
            </div>
            <span class="badge text-bg-primary">♥ {{ $b->votes_count }}</span>
          </li>
        @empty
          <li class="list-group-item text-secondary small">Belum ada build yang dikirim.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>

{{-- ============ Pengguna ============ --}}
<div class="card mb-3">
  <div class="card-header fw-semibold">Pengguna ({{ $users->total() }})</div>
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Daftar</th><th></th></tr></thead>
      <tbody>
      @foreach ($users as $u)
        @php $self = (int) $u->id === (int) auth()->id(); @endphp
        <tr>
          <td>{{ $u->username }} @if ($self)<span class="badge text-bg-light border">kamu</span>@endif</td>
          <td class="text-break">{{ $u->email }}</td>
          <td>
            @if ($self)
              <span class="badge text-bg-secondary">{{ $u->role }}</span>
            @else
              <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="d-flex gap-1">
                @csrf @method('PATCH')
                <select name="role" class="form-select form-select-sm" style="width:auto" aria-label="Role {{ $u->username }}">
                  @foreach ($roles as $r)<option value="{{ $r }}" @selected($u->role === $r)>{{ $r }}</option>@endforeach
                </select>
                <button class="btn btn-sm btn-outline-primary">Simpan</button>
              </form>
            @endif
          </td>
          <td class="small text-secondary">{{ optional($u->created_at)->format('d M Y') }}</td>
          <td class="text-end">
            @unless ($self)
              <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}"
                    onsubmit="return confirm('Hapus akun ini beserta build, favorit, dan catatannya?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-link text-danger p-0">Hapus</button>
              </form>
            @endunless
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  @if ($users->hasPages())<div class="card-footer">{{ $users->links() }}</div>@endif
</div>

{{-- ============ Build ============ --}}
<div class="card">
  <div class="card-header fw-semibold">Moderasi build ({{ $builds->total() }})</div>
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead><tr><th>Nama build</th><th>Hero</th><th>Pengirim</th><th class="text-end">Vote</th><th></th></tr></thead>
      <tbody>
      @forelse ($builds as $b)
        <tr>
          <td class="text-break">{{ $b->title }}</td>
          <td>{{ $b->hero->name ?? '—' }}</td>
          <td>{{ $b->user->username ?? '—' }}</td>
          <td class="text-end">{{ $b->votes_count }}</td>
          <td class="text-end">
            <form method="POST" action="{{ route('builds.destroy', $b) }}" onsubmit="return confirm('Hapus build ini?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-link text-danger p-0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada build.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if ($builds->hasPages())<div class="card-footer">{{ $builds->links() }}</div>@endif
</div>
@endsection
