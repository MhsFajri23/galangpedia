@extends('layouts.app')
@section('title', $owner->username . ' — Kartu profil')

@push('head')
  <link rel="stylesheet" href="{{ asset('css/profile-card.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap align-items-center gap-2 mb-3" style="max-width:760px;margin:0 auto">
  <a href="{{ route('leaderboard.index') }}" class="btn btn-sm btn-outline-secondary">← Leaderboard pemain</a>
  <button type="button" class="btn btn-sm btn-outline-secondary" id="copyLink">Salin tautan kartu</button>
  @if ($isOwner)
    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary ms-auto">Edit kartu profil</a>
  @endif
</div>

@if ($isOwner && ! ($profile && $profile->is_public && $profile->featured_hero_id))
  <div class="alert alert-warning py-2" style="max-width:760px;margin:0 auto 1rem">
    Kartu ini belum tampil di leaderboard. Pilih hero utama dan aktifkan opsi tampil di
    <a href="{{ route('profile.edit') }}">pengaturan kartu profil</a>.
  </div>
@endif

@include('profile._card')
@endsection

@push('scripts')
<script>
document.getElementById('copyLink').addEventListener('click', async (e) => {
  try { await navigator.clipboard.writeText(location.href); e.target.textContent = 'Tautan tersalin'; }
  catch (err) { prompt('Salin tautan ini:', location.href); }
});
</script>
@endpush
