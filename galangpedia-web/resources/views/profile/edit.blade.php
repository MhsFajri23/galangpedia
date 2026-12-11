@extends('layouts.app')
@section('title', 'Edit kartu profil — MLBBpedia')

@push('head')
  <link rel="stylesheet" href="{{ asset('css/profile-card.css') }}">
@endpush

@section('content')
<div class="mb-3">
  <h1 class="h4 mb-0">Kartu profil</h1>
  <div class="text-secondary small">Pilih hero favoritmu yang ingin tampil di leaderboard pemain. Orang lain bisa membuka kartumu dan melihat build serta win rate hero itu.</div>
</div>
<a href="{{ route('password.edit') }}" class="btn btn-outline-secondary btn-sm mb-3">Ganti password</a>
<form method="POST" action="{{ route('profile.update') }}" class="card mb-4" style="max-width:760px">
  @csrf @method('PUT')
  <div class="card-body">
    <h2 class="h6">Hero yang ditampilkan</h2>

    @if ($favorites->isEmpty())
      <div class="alert alert-info py-2 mb-3">
        Kamu belum punya hero favorit. <a href="{{ route('favorites.index') }}">Tandai hero favorit</a> dulu, lalu kembali ke sini.
      </div>
    @else
      <div class="row row-cols-1 row-cols-md-2 g-2 mb-2">
        <div class="col">
          <input type="radio" class="btn-check" name="featured_hero_id" id="fh0" value="" {{ empty($profile->featured_hero_id) ? 'checked' : '' }}>
          <label class="btn btn-outline-secondary w-100 text-start h-100" for="fh0">
            <span class="fw-semibold d-block">Tidak menampilkan hero</span>
            <span class="small d-block">Kartu tidak muncul di leaderboard</span>
          </label>
        </div>
        @foreach ($favorites as $f)
          @php
            $sel      = (int) ($profile->featured_hero_id ?? 0) === (int) $f->id;
            $hasBuild = in_array((int) $f->id, $buildHeroIds, true);
            $lg       = $latestByHero->get($f->id);
          @endphp
          <div class="col">
            <input type="radio" class="btn-check" name="featured_hero_id" id="fh{{ $f->id }}" value="{{ $f->id }}" {{ $sel ? 'checked' : '' }}>
            <label class="btn btn-outline-primary w-100 text-start d-flex align-items-center gap-2 h-100" for="fh{{ $f->id }}">
              <span class="ov s1"><img src="{{ asset($f->image_url) }}" alt="" onerror="this.style.visibility='hidden'"></span>
              <span class="flex-grow-1">
                <span class="fw-semibold d-block">{{ $f->name }}</span>
                <span class="small d-block">
                  {{ $hasBuild ? 'Build tersedia' : 'Belum ada build' }}
                  ·
                  {{ $lg ? rtrim(rtrim(number_format($lg->win_rate, 2), '0'), '.') . '% (' . $lg->matches . ' match)' : 'Belum ada win rate' }}
                </span>
              </span>
            </label>
          </div>
        @endforeach
      </div>
      <div class="form-text mb-3">
        Hanya hero favorit yang bisa dipilih. Isi kartunya dari
        <a href="{{ route('builds.index') }}">build</a> dan <a href="{{ route('winrate.index') }}">catatan win rate</a> untuk hero itu.
      </div>
    @endif

    <div class="mb-3">
      <label class="form-label small" for="tagline">Tagline <span class="text-secondary">(opsional, maks. 60 karakter)</span></label>
      <input type="text" name="tagline" id="tagline" class="form-control" maxlength="60"
             value="{{ old('tagline', $profile->tagline ?? '') }}" placeholder="Contoh: Main Mage sejak season 5">
    </div>

    <input type="hidden" name="is_public" value="0">
    <div class="form-check form-switch mb-3">
      <input class="form-check-input" type="checkbox" role="switch" name="is_public" value="1" id="pub"
             {{ ($profile->is_public ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="pub">Tampilkan kartuku di leaderboard pemain</label>
    </div>

    <button class="btn btn-primary">Simpan kartu profil</button>
    <a href="{{ route('players.show', $owner->id) }}" class="btn btn-outline-secondary">Lihat kartuku</a>
  </div>
</form>

<h2 class="h6 text-center">Kartu kamu saat ini</h2>
@include('profile._card')
@endsection
