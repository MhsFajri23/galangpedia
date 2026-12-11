@extends('layouts.favorit')
@section('title', 'Hero favorit — MLBBpedia')

@section('content')
@php
  // warna label role & nama pendek lane (sama dengan halaman Daftar Hero)
  $roleColor = ['Tank' => '#8EEBC4', 'Fighter' => '#FF8A5B', 'Assassin' => '#B79CFF', 'Mage' => '#FF9FCB', 'Marksman' => '#FFD84A', 'Support' => '#7FD4FF'];
  $laneName  = ['Roam' => 'Roam', 'Jungler' => 'Jungle', 'Mid Lane' => 'Mid', 'Gold Lane' => 'Gold', 'EXP Lane' => 'EXP'];
@endphp

{{-- HERO: judul + foto --}}
<section class="fv-card fv-hero">
  <div class="txt">
    <span class="fv-tag">Koleksimu</span>
    <h1>Hero favorit</h1>
    <p>Tandai hero yang sering kamu pakai dengan bintang. <span id="favCount">{{ count($favIds) }}</span> hero difavoritkan.</p>
  </div>
  <img src="{{ asset('img/daftar-hero/banner.jpg') }}" alt="Ilustrasi hero Mobile Legends" width="596" height="335">
</section>

<div class="fv-grid">
  <div class="fv-main">

    {{-- filter --}}
    <div class="fv-card fv-filter">
      <input type="search" id="q" class="fv-in" placeholder="Cari hero…">
      <select id="roleFilter" class="fv-sel">
        <option value="">Semua role</option>
        @foreach ($roles as $r)<option value="{{ $r }}">{{ $r }}</option>@endforeach
      </select>
      <div class="fv-seg" role="group" aria-label="Filter favorit">
        <button type="button" class="btn btn-sm btn-primary" id="showAll">Semua hero</button>
        <button type="button" class="btn btn-sm btn-outline-primary" id="showFav">Favoritku</button>
      </div>
    </div>

    {{-- daftar hero --}}
    <div class="fv-heroes" id="grid">
      @foreach ($heroes as $h)
        @php
          $on = in_array((int) $h->id, $favIds, true);
          $lanes = collect(explode('/', (string) $h->lane))->map(fn ($x) => trim($x))->filter()->map(fn ($x) => $laneName[$x] ?? $x)->implode(' / ');
        @endphp
        <div class="hero-col" data-name="{{ strtolower($h->name) }}" data-role="{{ $h->role }}" data-fav="{{ $on ? 1 : 0 }}">
          <div class="hero-card {{ $on ? 'fav' : '' }}">
            <span class="rc" style="background:{{ $roleColor[$h->role] ?? '#B79CFF' }}">{{ $h->role }}</span>
            <button type="button" class="star {{ $on ? 'on' : '' }}" data-id="{{ $h->id }}"
                    aria-label="Favorit {{ $h->name }}" aria-pressed="{{ $on ? 'true' : 'false' }}">{{ $on ? '★' : '☆' }}</button>
            <div class="thumb"><img src="{{ asset($h->image_url) }}" alt="{{ $h->name }}" loading="lazy" onerror="this.style.visibility='hidden'"></div>
            <div class="nm">
              <b>{{ $h->name }}</b>
              <small>{{ $lanes }}</small>
              <a class="catat" href="{{ route('winrate.index', ['hero' => $h->id]) }}">Catat win rate</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <div id="empty" class="d-none">Belum ada hero yang cocok. Ubah pencarian atau tandai hero dengan bintang.</div>
  </div>

  {{-- sidebar --}}
  <aside class="fv-card fv-side">
    <div class="fv-head">Paling difavoritkan</div>
    <ul class="fv-list">
      @forelse ($popular as $p)
        <li>
          <span class="ov s1"><img src="{{ asset($p->image_url) }}" alt="" onerror="this.style.visibility='hidden'"></span>
          <span class="name">{{ $p->name }}</span>
          <span class="fv-badge">★ {{ $p->total }}</span>
        </li>
      @empty
        <li class="fv-empty-li">Belum ada data. Jadilah yang pertama menandai hero favorit.</li>
      @endforelse
    </ul>
  </aside>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const cols = [...document.querySelectorAll('.hero-col')];
  const q = document.getElementById('q'), roleSel = document.getElementById('roleFilter');
  const bAll = document.getElementById('showAll'), bFav = document.getElementById('showFav');
  let onlyFav = false;

  function apply() {
    const term = q.value.trim().toLowerCase(), role = roleSel.value;
    let shown = 0;
    cols.forEach(c => {
      const ok = (!term || c.dataset.name.includes(term))
              && (!role || c.dataset.role === role)
              && (!onlyFav || c.dataset.fav === '1');
      c.classList.toggle('d-none', !ok);
      if (ok) shown++;
    });
    document.getElementById('empty').classList.toggle('d-none', shown > 0);
  }
  q.addEventListener('input', apply);
  roleSel.addEventListener('change', apply);
  bAll.addEventListener('click', () => { onlyFav = false; bAll.className = 'btn btn-sm btn-primary'; bFav.className = 'btn btn-sm btn-outline-primary'; apply(); });
  bFav.addEventListener('click', () => { onlyFav = true;  bFav.className = 'btn btn-sm btn-primary'; bAll.className = 'btn btn-sm btn-outline-primary'; apply(); });

  document.getElementById('grid').addEventListener('click', async (e) => {
    const btn = e.target.closest('.star');
    if (!btn || btn.disabled) return;
    btn.disabled = true;
    try {
      const r = await api('{{ url('/favorites') }}/' + btn.dataset.id, 'POST');
      btn.classList.toggle('on', r.favorited);
      btn.textContent = r.favorited ? '★' : '☆';
      btn.setAttribute('aria-pressed', r.favorited ? 'true' : 'false');
      const col = btn.closest('.hero-col');
      col.dataset.fav = r.favorited ? '1' : '0';
      col.querySelector('.hero-card').classList.toggle('fav', r.favorited);
      document.getElementById('favCount').textContent = r.total;
      apply();
    } catch (err) { alert(err.message); }
    btn.disabled = false;
  });
})();
</script>
@endpush