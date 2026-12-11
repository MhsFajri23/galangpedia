@extends('layouts.player')
@section('title', 'Edit kartu profil — MLBBpedia')

@section('content')
<header class="pl-head">
  <span class="tag">Kartu profil</span>
  <h1>Atur kartumu</h1>
  <p>Pilih hero favoritmu yang ingin tampil di leaderboard pemain. Orang lain bisa membuka kartumu dan melihat build serta win rate hero itu.</p>
</header>

<div class="pl-edit">
  <form method="POST" action="{{ route('profile.update') }}" class="pl-card">
    @csrf @method('PUT')
    <div class="hd" style="--c:var(--sun)">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1 6.2-5.5-2.9-5.5 2.9 1-6.2L3 9.6l6.2-.9z"/></svg>
      Hero yang ditampilkan
    </div>
    <div class="bd">
      @if ($favorites->isEmpty())
        <div class="pl-alert warn" style="margin:0">
          <span>Kamu belum punya hero favorit. <a href="{{ route('favorites.index') }}">Tandai hero favorit</a> dulu, lalu kembali ke sini.</span>
        </div>
      @else
        <div>
          <div class="pl-picks" role="radiogroup" aria-label="Hero yang ditampilkan">
            <label class="pl-pick" for="fh0">
              <input type="radio" class="sr" name="featured_hero_id" id="fh0" value="" {{ empty($profile->featured_hero_id) ? 'checked' : '' }}>
              <span class="box">
                <span class="thumb none"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m5.6 5.6 12.8 12.8"/></svg></span>
                <span class="t"><b>Tidak menampilkan hero</b><small>Kartu tidak muncul di leaderboard</small></span>
                <span class="tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span>
              </span>
            </label>
            @foreach ($favorites as $f)
              @php
                $sel      = (int) ($profile->featured_hero_id ?? 0) === (int) $f->id;
                $hasBuild = in_array((int) $f->id, $buildHeroIds, true);
                $lg       = $latestByHero->get($f->id);
              @endphp
              <label class="pl-pick" for="fh{{ $f->id }}">
                <input type="radio" class="sr" name="featured_hero_id" id="fh{{ $f->id }}" value="{{ $f->id }}" {{ $sel ? 'checked' : '' }}>
                <span class="box">
                  <span class="thumb"><img src="{{ asset($f->image_url) }}" alt="" onerror="this.style.visibility='hidden'"></span>
                  <span class="t">
                    <b>{{ $f->name }}</b>
                    <small>{{ $hasBuild ? 'Build tersedia' : 'Belum ada build' }} · {{ $lg ? rtrim(rtrim(number_format($lg->win_rate, 2), '0'), '.') . '% (' . $lg->matches . ' match)' : 'Belum ada win rate' }}</small>
                  </span>
                  <span class="tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span>
                </span>
              </label>
            @endforeach
          </div>
          <p class="pl-help">
            Hanya hero favorit yang bisa dipilih. Isi kartunya dari
            <a href="{{ route('builds.index') }}">build</a> dan <a href="{{ route('winrate.index') }}">catatan win rate</a> untuk hero itu.
          </p>
        </div>
      @endif

      <div>
        <label class="pl-label" for="tagline">Tagline <small>(opsional, maks. 60 karakter)</small></label>
        <input type="text" name="tagline" id="tagline" class="pl-in @error('tagline') err @enderror" maxlength="60"
               value="{{ old('tagline', $profile->tagline ?? '') }}" placeholder="Contoh: Main Mage sejak season 5">
        @error('tagline')<div class="pl-err">{{ $message }}</div>@enderror
      </div>

      <input type="hidden" name="is_public" value="0">
      <label class="pl-switch" for="pub">
        <input class="sr" type="checkbox" role="switch" name="is_public" value="1" id="pub" {{ ($profile->is_public ?? true) ? 'checked' : '' }}>
        <span class="trk" aria-hidden="true"></span>
        Tampilkan kartuku di leaderboard pemain
      </label>

      <div class="pl-actions">
        <button class="btn-n btn-grape">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Simpan kartu profil
        </button>
        <a href="{{ route('players.show', $owner->id) }}" class="btn-n">Lihat kartuku</a>
        <a href="{{ route('password.edit') }}" class="btn-n btn-sun">
          <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Ganti password
        </a>
      </div>
    </div>
  </form>

  <section class="pl-sticky" aria-label="Pratinjau kartu">
    <div class="chip" style="--c:var(--mint);margin-bottom:14px">Kartu kamu saat ini</div>
    @include('profile._card')
  </section>
</div>
@endsection
