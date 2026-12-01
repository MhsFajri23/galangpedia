@extends('layouts.app')
@section('title', 'Leaderboard build — MLBBpedia')

@section('content')
<div class="mb-3">
  <h1 class="h4 mb-0">Leaderboard build</h1>
  <div class="text-secondary small">Build favorit dari para pemain, diurutkan dari vote terbanyak.</div>
</div>

<div class="row g-3">
  {{-- ============ Daftar leaderboard ============ --}}
  <div class="col-lg-7">
    <form method="GET" class="card mb-3"><div class="card-body d-flex flex-wrap gap-2 align-items-center">
      <label for="fh" class="small text-secondary mb-0">Hero</label>
      <select name="hero" id="fh" class="form-select" style="max-width:220px" onchange="this.form.submit()">
        <option value="">Semua hero</option>
        @foreach ($heroes as $h)
          <option value="{{ $h->id }}" @selected((int) $heroId === (int) $h->id)>{{ $h->name }}</option>
        @endforeach
      </select>
      @if ($heroId)<a href="{{ route('builds.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
      <span class="ms-auto small text-secondary">{{ $builds->total() }} build</span>
    </div></form>

    @forelse ($builds as $i => $b)
      @php
        $rank = $builds->firstItem() + $i;
        $mine = auth()->check() && (int) auth()->id() === (int) $b->user_id;
        $voted = in_array($b->id, $votedIds);
        $total = 0;
      @endphp
      <div class="card mb-2">
        <div class="card-body">
          <div class="d-flex align-items-center gap-3">
            <span class="rank {{ $rank <= 3 ? 'r'.$rank : '' }}">{{ $rank }}</span>
            <span class="ov s2"><img src="{{ asset($b->hero->image_url ?? '') }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></span>
            <div class="flex-grow-1" style="min-width:0">
              <div class="fw-semibold text-truncate">{{ $b->title }}</div>
              <div class="small text-secondary">{{ $b->hero->name ?? 'Hero dihapus' }} · oleh {{ $b->user->username ?? 'pengguna dihapus' }}</div>
            </div>
            <div class="text-end">
              @if ($mine)
                <button class="btn btn-sm btn-outline-secondary vote-btn" disabled title="Build milikmu">♥ <span class="vc">{{ $b->votes_count }}</span></button>
              @elseif (auth()->check())
                <button class="btn btn-sm btn-outline-primary vote-btn {{ $voted ? 'on' : '' }}" data-id="{{ $b->id }}">♥ <span class="vc">{{ $b->votes_count }}</span></button>
              @else
                <a class="btn btn-sm btn-outline-primary vote-btn" href="{{ route('login') }}" title="Masuk untuk vote">♥ {{ $b->votes_count }}</a>
              @endif
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 mt-3">
            @foreach (($b->items ?? []) as $iid)
              @php $it = $itemMap->get($iid); $total += $it->price ?? 0; @endphp
              <span class="it" title="{{ $it->name ?? 'Item dihapus' }}">
                @if ($it)<img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" loading="lazy" onerror="this.style.visibility='hidden'">@endif
              </span>
            @endforeach
          </div>

          <div class="small text-secondary mt-2">
            Total harga {{ number_format($total) }}
            @if ($b->note)<div class="text-body mt-1" style="white-space:pre-line">{{ $b->note }}</div>@endif
          </div>

          @if ($mine || (auth()->check() && auth()->user()->isAdmin()))
            <form method="POST" action="{{ route('builds.destroy', $b) }}" class="mt-2" onsubmit="return confirm('Hapus build ini?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-link text-danger p-0">Hapus build</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <div class="card"><div class="card-body text-center text-secondary py-5">
        Belum ada build{{ $heroId ? ' untuk hero ini' : '' }}. Susun build favoritmu di formulir {{ auth()->check() ? 'sebelah' : 'setelah masuk' }}.
      </div></div>
    @endforelse

    <div class="mt-3">{{ $builds->links() }}</div>
  </div>

  {{-- ============ Form kirim build ============ --}}
  <div class="col-lg-5">
    <div class="card sticky-form">
      <div class="card-header fw-semibold">Bagikan build favoritmu</div>
      <div class="card-body">
        @guest
          <p class="mb-3">Masuk dulu untuk membagikan build dan memberi vote.</p>
          <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
          <a href="{{ route('register') }}" class="btn btn-outline-primary">Daftar</a>
        @else
          <form method="POST" action="{{ route('builds.store') }}" id="buildForm">
            @csrf
            <div class="mb-3">
              <label class="form-label small" for="hero_id">Hero</label>
              <select name="hero_id" id="hero_id" class="form-select" required>
                <option value="">Pilih hero…</option>
                @foreach ($heroes as $h)
                  <option value="{{ $h->id }}" @selected((int) old('hero_id', $heroId) === (int) $h->id)>{{ $h->name }}@if ($myBuilds->has((int) $h->id)) (sudah ada buildmu)@endif</option>
                @endforeach
              </select>
              <div class="form-text" id="hint"></div>
            </div>

            <div class="mb-3">
              <label class="form-label small" for="title">Nama build</label>
              <input type="text" name="title" id="title" class="form-control" maxlength="80" required
                     placeholder="Contoh: Burst mage untuk late game" value="{{ old('title') }}">
            </div>

            <div class="mb-3">
              <div class="form-label small mb-1">Item (maks. 6)</div>
              <div class="eq-panel">
                <div class="d-flex flex-wrap gap-3" id="slots"></div>
                <div class="small mt-2" style="opacity:.85">Total harga: <b id="total">0</b></div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small" for="note">Catatan <span class="text-secondary">(opsional)</span></label>
              <textarea name="note" id="note" class="form-control" rows="3" maxlength="500"
                        placeholder="Kapan build ini dipakai, urutan beli, dll.">{{ old('note') }}</textarea>
            </div>

            <div id="hiddenItems"></div>
            <button class="btn btn-primary w-100">Simpan build</button>
            <div class="form-text">Satu pemain hanya punya satu build per hero. Mengirim lagi akan memperbarui build sebelumnya.</div>
          </form>
        @endguest
      </div>
    </div>
  </div>
</div>

{{-- ============ Modal pilih item ============ --}}
@auth
<div class="modal fade" id="itemModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h6">Pilih item untuk slot <span id="slotNo"></span></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex flex-wrap gap-2 mb-3">
          <input type="search" id="itemQ" class="form-control" style="max-width:220px" placeholder="Cari item…">
          <select id="itemCat" class="form-select" style="max-width:160px"><option value="">Semua kategori</option></select>
        </div>
        <div class="pick-grid" id="pickGrid"></div>
      </div>
    </div>
  </div>
</div>
@endauth
@endsection

@push('scripts')
@auth
@php
  $itemsJs = $items->map(function ($i) {
      return ['id' => $i->id, 'name' => $i->name, 'cat' => $i->category, 'price' => (int) $i->price, 'img' => asset($i->image_url)];
  })->values()->all();
  $mineJs   = (object) $myBuilds->all();
  $oldItems = array_map('intval', (array) old('items', []));
@endphp
<script>
(function () {
  const ITEMS = @json($itemsJs);
  const MINE  = @json($mineJs);
  const OLD   = @json($oldItems);
  const byId  = Object.fromEntries(ITEMS.map(i => [i.id, i]));
  const MAX = 6;

  let slots = Array(MAX).fill(null), cur = 0;
  OLD.slice(0, MAX).forEach((id, i) => { if (byId[id]) slots[i] = id; });

  const $ = id => document.getElementById(id);
  const modal = new bootstrap.Modal($('itemModal'));

  function esc(s) { return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

  function renderSlots() {
    const wrap = $('slots'); wrap.innerHTML = '';
    slots.forEach((id, i) => {
      const w = document.createElement('div'); w.className = 'slot-wrap';
      const b = document.createElement('button'); b.type = 'button'; b.className = 'bslot';
      b.setAttribute('aria-label', 'Slot item ' + (i + 1));
      if (id) { b.innerHTML = '<img src="' + esc(byId[id].img) + '" alt="' + esc(byId[id].name) + '" title="' + esc(byId[id].name) + '">'; }
      else { b.textContent = '+'; }
      b.onclick = () => openPicker(i);
      w.appendChild(b);
      if (id) {
        const x = document.createElement('button'); x.type = 'button'; x.className = 'slot-x'; x.textContent = '×';
        x.setAttribute('aria-label', 'Kosongkan slot ' + (i + 1));
        x.onclick = () => { slots[i] = null; renderSlots(); };
        w.appendChild(x);
      }
      wrap.appendChild(w);
    });
    $('total').textContent = slots.filter(Boolean).reduce((s, id) => s + byId[id].price, 0).toLocaleString('id-ID');
  }

  function openPicker(i) { cur = i; $('slotNo').textContent = i + 1; $('itemQ').value = ''; renderPicker(); modal.show(); }

  function renderPicker() {
    const term = $('itemQ').value.trim().toLowerCase(), cat = $('itemCat').value;
    const grid = $('pickGrid'); grid.innerHTML = '';
    ITEMS.filter(i => (!cat || i.cat === cat) && (!term || i.name.toLowerCase().includes(term))).forEach(i => {
      const used = slots.includes(i.id) && slots[cur] !== i.id;
      const b = document.createElement('button'); b.type = 'button'; b.className = 'pick-item' + (used ? ' used' : '');
      b.title = i.name + ' — ' + i.price.toLocaleString('id-ID');
      b.innerHTML = '<span class="it"><img src="' + esc(i.img) + '" alt="" loading="lazy" onerror="this.style.visibility=\'hidden\'"></span><span class="nm">' + esc(i.name) + '</span>';
      b.onclick = () => { if (used) return; slots[cur] = i.id; renderSlots(); modal.hide(); };
      grid.appendChild(b);
    });
    if (!grid.children.length) grid.innerHTML = '<div class="text-secondary small p-2">Item tidak ditemukan.</div>';
  }

  [...new Set(ITEMS.map(i => i.cat))].forEach(c => { const o = document.createElement('option'); o.value = c; o.textContent = c; $('itemCat').appendChild(o); });
  $('itemQ').addEventListener('input', renderPicker);
  $('itemCat').addEventListener('change', renderPicker);

  // pilih hero yang sudah punya build -> isi form dengan build lamanya
  function onHero() {
    const id = $('hero_id').value, m = MINE[id];
    if (m) {
      $('title').value = m.title; $('note').value = m.note || '';
      slots = Array(MAX).fill(null); (m.items || []).slice(0, MAX).forEach((x, i) => { if (byId[x]) slots[i] = x; });
      $('hint').textContent = 'Kamu sudah punya build untuk hero ini. Menyimpan akan memperbaruinya.';
      renderSlots();
    } else { $('hint').textContent = ''; }
  }
  $('hero_id').addEventListener('change', onHero);

  $('buildForm').addEventListener('submit', (e) => {
    const chosen = slots.filter(Boolean);
    if (!chosen.length) { e.preventDefault(); alert('Pilih minimal 1 item untuk build-mu.'); return; }
    $('hiddenItems').innerHTML = chosen.map(id => '<input type="hidden" name="items[]" value="' + id + '">').join('');
  });

  renderSlots();
  if ($('hero_id').value && !OLD.length && !$('title').value) onHero();   // hero terpilih dari filter
})();
</script>
@endauth

<script>
document.querySelectorAll('.vote-btn[data-id]').forEach(btn => {
  btn.addEventListener('click', async () => {
    btn.disabled = true;
    try {
      const r = await api('{{ url('/builds') }}/' + btn.dataset.id + '/vote', 'POST');
      btn.classList.toggle('on', r.voted);
      btn.querySelector('.vc').textContent = r.votes;
    } catch (e) { alert(e.message); }
    btn.disabled = false;
  });
});
</script>
@endpush