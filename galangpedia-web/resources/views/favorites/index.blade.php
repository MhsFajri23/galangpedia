@extends('layouts.app')
@section('title', 'Hero favorit — MLBBpedia')

@section('content')
<div class="d-flex flex-wrap align-items-end gap-2 mb-3">
  <div>
    <h1 class="h4 mb-0">Hero favorit</h1>
    <div class="text-secondary small">Tandai hero yang sering kamu pakai dengan bintang. <span id="favCount" class="fw-semibold">{{ count($favIds) }}</span> hero difavoritkan.</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-9">
    <div class="card mb-3"><div class="card-body d-flex flex-wrap gap-2 align-items-center">
      <input type="search" id="q" class="form-control" style="max-width:220px" placeholder="Cari hero…">
      <select id="roleFilter" class="form-select" style="max-width:170px">
        <option value="">Semua role</option>
        @foreach ($roles as $r)<option value="{{ $r }}">{{ $r }}</option>@endforeach
      </select>
      <div class="btn-group ms-auto" role="group" aria-label="Filter favorit">
        <button type="button" class="btn btn-sm btn-primary" id="showAll">Semua hero</button>
        <button type="button" class="btn btn-sm btn-outline-primary" id="showFav">Favoritku</button>
      </div>
    </div></div>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-2" id="grid">
      @foreach ($heroes as $h)
        @php $on = in_array((int) $h->id, $favIds, true); @endphp
        <div class="col hero-col" data-name="{{ strtolower($h->name) }}" data-role="{{ $h->role }}" data-fav="{{ $on ? 1 : 0 }}">
          <div class="hero-card {{ $on ? 'fav' : '' }}">
            <button type="button" class="star {{ $on ? 'on' : '' }}" data-id="{{ $h->id }}"
                    aria-label="Favorit {{ $h->name }}" aria-pressed="{{ $on ? 'true' : 'false' }}">{{ $on ? '★' : '☆' }}</button>
            <span class="ov s2"><img src="{{ asset($h->image_url) }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></span>
            <div class="nm">{{ $h->name }}</div>
            <div class="small text-secondary">{{ $h->role }}</div>
            <a class="small" href="{{ route('winrate.index', ['hero' => $h->id]) }}">Catat win rate</a>
          </div>
        </div>
      @endforeach
    </div>
    <div id="empty" class="text-center text-secondary py-5 d-none">Belum ada hero yang cocok. Ubah pencarian atau tandai hero dengan bintang.</div>
  </div>

  <div class="col-lg-3">
    <div class="card">
      <div class="card-header fw-semibold">Paling difavoritkan</div>
      <ul class="list-group list-group-flush">
        @forelse ($popular as $p)
          <li class="list-group-item d-flex align-items-center gap-2">
            <span class="ov s1"><img src="{{ asset($p->image_url) }}" alt="" onerror="this.style.visibility='hidden'"></span>
            <span class="flex-grow-1">{{ $p->name }}</span>
            <span class="badge text-bg-warning">★ {{ $p->total }}</span>
          </li>
        @empty
          <li class="list-group-item text-secondary small">Belum ada data. Jadilah yang pertama menandai hero favorit.</li>
        @endforelse
      </ul>
    </div>
  </div>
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
