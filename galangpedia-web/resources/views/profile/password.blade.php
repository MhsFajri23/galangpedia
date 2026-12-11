@extends('layouts.player')
@section('title', 'Ganti password — MLBBpedia')

@section('content')
<div class="pl-narrow" style="max-width:520px">
  <header class="pl-head">
    <span class="tag">Keamanan akun</span>
    <h1>Ganti password</h1>
    <p>Masukkan password saat ini, lalu pilih password baru.</p>
  </header>

  <form method="POST" action="{{ route('password.update') }}" class="pl-card">
    @csrf @method('PUT')
    <div class="hd" style="--c:var(--bubble)">
      <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
      Password
    </div>
    <div class="bd">
      <div>
        <label class="pl-label" for="cp">Password saat ini</label>
        <input type="password" id="cp" name="current_password" class="pl-in @error('current_password') err @enderror" autocomplete="current-password" required>
        @error('current_password')<div class="pl-err">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="pl-label" for="np">Password baru</label>
        <input type="password" id="np" name="password" class="pl-in @error('password') err @enderror" autocomplete="new-password" required>
        @error('password')<div class="pl-err">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="pl-label" for="np2">Ulangi password baru</label>
        <input type="password" id="np2" name="password_confirmation" class="pl-in" autocomplete="new-password" required>
      </div>
      <div class="pl-actions">
        <button type="submit" class="btn-n btn-grape">Simpan</button>
        <a href="{{ route('profile.edit') }}" class="btn-n">Kembali</a>
      </div>
    </div>
  </form>
</div>
@endsection
