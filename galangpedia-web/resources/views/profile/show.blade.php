@extends('layouts.player')
@section('title', $owner->username . ' — Kartu profil')

@section('content')
<div class="pl-bar-act">
  <a href="{{ route('leaderboard.index') }}" class="btn-n btn-sm">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Leaderboard pemain
  </a>
  <button type="button" class="btn-n btn-sm" id="copyLink">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/></svg><span>Salin tautan kartu</span>
  </button>
  @if ($isOwner)
    <a href="{{ route('profile.edit') }}" class="btn-n btn-sm btn-grape push">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit kartu profil
    </a>
  @endif
</div>

@if ($isOwner && ! ($profile && $profile->is_public && $profile->featured_hero_id))
  <div class="pl-alert warn pl-narrow" role="status">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg>
    <span>Kartu ini belum tampil di leaderboard. Pilih hero utama dan aktifkan opsi tampil di
    <a href="{{ route('profile.edit') }}">pengaturan kartu profil</a>.</span>
  </div>
@endif

@include('profile._card')
@endsection

@push('scripts')
<script>
document.getElementById('copyLink').addEventListener('click', async (e) => {
  const label = e.currentTarget.querySelector('span');
  try { await navigator.clipboard.writeText(location.href); label.textContent = 'Tautan tersalin'; }
  catch (err) { prompt('Salin tautan ini:', location.href); }
});
</script>
@endpush
