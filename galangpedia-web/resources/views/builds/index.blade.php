@extends('layouts.player')
@section('title', 'Leaderboard build — MolePedia')
@push('head')<link rel="stylesheet" href="{{ asset('css/builds.css') }}?v={{ filemtime(public_path('css/builds.css')) }}">@endpush

@section('content')
@php
  $showPodium = $builds->onFirstPage() && $builds->count() > 0;
  $podium     = $showPodium ? $builds->getCollection()->take(3)->values() : collect();
  $rest       = $showPodium ? $builds->getCollection()->slice(3)->values() : $builds->getCollection();
  $restStart  = $builds->firstItem() + ($showPodium ? 3 : 0);
  $priceOf    = fn ($b) => collect($b->items ?? [])->sum(fn ($iid) => $itemMap->get($iid)->price ?? 0);
@endphp

{{-- ============ Banner + kartu cara ikut ============ --}}
<div class="pl-top">
  <section class="pl-banner">
    <span class="tag">Peringkat build</span>
    <h1>Leaderboard build</h1>
    <p>Build favorit dari para pemain, diurutkan dari vote terbanyak.</p>
    <div class="acts">
      @auth
        <a href="#bagikan" class="btn-n btn-sun">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Bagikan build-ku
        </a>
      @else
        <a href="{{ route('login') }}" class="btn-n btn-sun">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>Masuk untuk memberi vote
        </a>
      @endauth
      <a href="{{ route('leaderboard.index') }}" class="btn-n">Lihat pemain</a>
    </div>
  </section>

  <aside class="pl-side" aria-label="Cara ikut tampil">
    <span class="live"><i></i>{{ number_format($builds->total()) }} build terdaftar</span>
    <div class="pl-feat">
      <span class="tile" style="--c:var(--sun)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1 6.2-5.5-2.9-5.5 2.9 1-6.2L3 9.6l6.2-.9z"/></svg></span>
      <div><b>Pilih hero</b><small>Satu pemain, satu build per hero.</small></div>
    </div>
    <div class="pl-feat">
      <span class="tile" style="--c:var(--mint)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 3 8l9 5 9-5z"/><path d="m3 13 9 5 9-5"/></svg></span>
      <div><b>Susun maksimal 6 item</b><small>Total harga dihitung otomatis.</small></div>
    </div>
    <div class="pl-feat">
      <span class="tile" style="--c:var(--bubble)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-4.4-9.3-9A5.2 5.2 0 0 1 12 6.6 5.2 5.2 0 0 1 21.3 12C19 16.6 12 21 12 21z"/></svg></span>
      <div><b>Kumpulkan vote</b><small>Build terbanyak vote naik ke podium.</small></div>
    </div>
  </aside>
</div>

{{-- ============ Bagikan build: panel lipat di bawah banner ============ --}}
<details class="pl-card bd-share" id="bagikan" @if ($errors->any() || old('title') || old('hero_id')) open @endif>
  <summary class="hd" style="--c:var(--sun)">
    <span>Bagikan build favoritmu</span>
    <span class="sub">Satu build per hero, maks. 6 item</span>
    <svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
  </summary>
  <div class="bd">
    @guest
      <div class="bd-guest">
        <p style="margin:0;font-weight:700">Masuk dulu untuk membagikan build dan memberi vote.</p>
        <div class="acts">
          <a href="{{ route('login') }}" class="btn-n btn-grape">Masuk</a>
          <a href="{{ route('register') }}" class="btn-n">Daftar</a>
        </div>
      </div>
    @else
      <form method="POST" action="{{ route('builds.store') }}" id="buildForm" class="bd-form">
        @csrf
        <div class="bd-col">
          <div>
            <label class="pl-label" for="hero_id">Hero</label>
            <select name="hero_id" id="hero_id" class="pl-sel" style="width:100%" required>
              <option value="">Pilih hero…</option>
              @foreach ($heroes as $h)
                <option value="{{ $h->id }}" @selected((int) old('hero_id', $heroId) === (int) $h->id)>{{ $h->name }}@if ($myBuilds->has((int) $h->id)) (sudah ada buildmu)@endif</option>
              @endforeach
            </select>
            <div class="bd-hint" id="hint"></div>
          </div>
          <div>
            <label class="pl-label" for="title">Nama build</label>
            <input type="text" name="title" id="title" class="pl-in" maxlength="80" required
                   placeholder="Contoh: Burst mage untuk late game" value="{{ old('title') }}">
          </div>
          <div>
            <label class="pl-label" for="note">Catatan <small>(opsional)</small></label>
            <textarea name="note" id="note" class="pl-in" rows="3" maxlength="500"
                      placeholder="Kapan build ini dipakai, urutan beli, dll.">{{ old('note') }}</textarea>
          </div>
        </div>

        <div class="bd-col">
          <div>
            <div class="pl-label">Item <small>(maks. 6)</small></div>
            <div class="eq-panel">
              <div class="slots" id="slots"></div>
              <div class="eq-total">Total harga: <b id="total">0</b></div>
            </div>
          </div>
          <div id="hiddenItems"></div>
          <button class="btn-n btn-grape bd-save">Simpan build</button>
          <div class="pl-help" style="margin-top:-6px">Satu pemain hanya punya satu build per hero. Mengirim lagi akan memperbarui build sebelumnya.</div>
        </div>
      </form>
    @endguest
  </div>
</details>

{{-- ============ Filter hero ============ --}}
<form method="GET" class="pl-filter">
  <label for="fh" class="sr">Hero</label>
  <select name="hero" id="fh" class="pl-sel" aria-label="Filter hero" onchange="this.form.submit()">
    <option value="">Semua hero</option>
    @foreach ($heroes as $h)
      <option value="{{ $h->id }}" @selected((int) $heroId === (int) $h->id)>{{ $h->name }}</option>
    @endforeach
  </select>
  @if ($heroId)<a href="{{ route('builds.index') }}" class="btn-n btn-sm">Reset</a>@endif
  <span class="total">{{ number_format($builds->total()) }} build</span>
</form>

{{-- ============ Podium 3 teratas ============ --}}
@if ($podium->isNotEmpty())
  <div class="pl-podium">
    @foreach ($podium as $i => $b)
      @php
        $rank  = $builds->firstItem() + $i;
        $mine  = auth()->check() && (int) auth()->id() === (int) $b->user_id;
        $voted = in_array($b->id, $votedIds);
      @endphp
      <article class="pl-pod p{{ $rank }} {{ $mine ? 'mine' : '' }}">
        <div class="top">
          <span class="medal">#{{ $rank }}</span>
          <span class="lbl">{{ [1 => 'Juara 1', 2 => 'Juara 2', 3 => 'Juara 3'][$rank] ?? '' }}</span>
          @if ($mine)<span class="chip" style="--c:var(--mint)">kamu</span>@endif
        </div>
        <div class="art"><img src="{{ asset($b->hero->image_url ?? '') }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></div>
        <div class="info">
          <div class="pl-name bd-title">{{ $b->title }}</div>
          <div class="pl-sub">{{ $b->hero->name ?? 'Hero dihapus' }} · oleh {{ $b->user->username ?? 'pengguna dihapus' }}</div>
          <div class="pl-items">
            @foreach (($b->items ?? []) as $iid)
              @php $it = $itemMap->get($iid); @endphp
              <span class="pl-it" title="{{ $it->name ?? 'Item dihapus' }}">@if ($it)<img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" loading="lazy" onerror="this.style.visibility='hidden'">@endif</span>
            @endforeach
          </div>
          @if ($b->note)<div class="pl-note" style="white-space:pre-line">{{ $b->note }}</div>@endif
          @if ($mine || (auth()->check() && auth()->user()->isAdmin()))
            <form method="POST" action="{{ route('builds.destroy', $b) }}" class="bd-del-form" onsubmit="return confirm('Hapus build ini?')">
              @csrf @method('DELETE')
              <button class="bd-del">Hapus build</button>
            </form>
          @endif
        </div>
        <div class="bd-podfoot">
          <span class="bd-price">Total <b>{{ number_format($priceOf($b)) }}</b></span>
          @if ($mine)
            <button class="vote-btn" disabled title="Build milikmu">♥ <span class="vc">{{ $b->votes_count }}</span></button>
          @elseif (auth()->check())
            <button class="vote-btn {{ $voted ? 'on' : '' }}" data-id="{{ $b->id }}">♥ <span class="vc">{{ $b->votes_count }}</span></button>
          @else
            <a class="vote-btn" href="{{ route('login') }}" title="Masuk untuk vote">♥ {{ $b->votes_count }}</a>
          @endif
        </div>
      </article>
    @endforeach
  </div>
@endif

{{-- ============ Peringkat berikutnya ============ --}}
  @forelse ($rest as $i => $b)
    @php
      $rank  = $restStart + $i;
      $mine  = auth()->check() && (int) auth()->id() === (int) $b->user_id;
      $voted = in_array($b->id, $votedIds);
    @endphp
    <article class="pl-row {{ $mine ? 'mine' : '' }}">
      <span class="pl-rank">{{ $rank }}</span>
      <span class="pl-thumb"><img src="{{ asset($b->hero->image_url ?? '') }}" alt="" loading="lazy" onerror="this.style.visibility='hidden'"></span>
      <div class="who">
        <div class="bd-title">{{ $b->title }} @if ($mine)<span class="chip" style="--c:var(--mint);font-family:'Public Sans',sans-serif;letter-spacing:0">kamu</span>@endif</div>
        <div class="pl-sub">{{ $b->hero->name ?? 'Hero dihapus' }} · oleh {{ $b->user->username ?? 'pengguna dihapus' }}</div>
      </div>
      <div class="vote-col">
        @if ($mine)
          <button class="vote-btn" disabled title="Build milikmu">♥ <span class="vc">{{ $b->votes_count }}</span></button>
        @elseif (auth()->check())
          <button class="vote-btn {{ $voted ? 'on' : '' }}" data-id="{{ $b->id }}">♥ <span class="vc">{{ $b->votes_count }}</span></button>
        @else
          <a class="vote-btn" href="{{ route('login') }}" title="Masuk untuk vote">♥ {{ $b->votes_count }}</a>
        @endif
      </div>
      <div class="bld">
        <div class="pl-items">
          @foreach (($b->items ?? []) as $iid)
            @php $it = $itemMap->get($iid); @endphp
            <span class="pl-it" title="{{ $it->name ?? 'Item dihapus' }}">@if ($it)<img src="{{ asset($it->image_url) }}" alt="{{ $it->name }}" loading="lazy" onerror="this.style.visibility='hidden'">@endif</span>
          @endforeach
        </div>
        <div class="bd-price">Total harga <b>{{ number_format($priceOf($b)) }}</b></div>
        @if ($b->note)<p class="bd-note">{{ $b->note }}</p>@endif
        @if ($mine || (auth()->check() && auth()->user()->isAdmin()))
          <form method="POST" action="{{ route('builds.destroy', $b) }}" class="bd-del-form" onsubmit="return confirm('Hapus build ini?')">
            @csrf @method('DELETE')
            <button class="bd-del">Hapus build</button>
          </form>
        @endif
      </div>
    </article>
  @empty
    @if ($podium->isEmpty())
      <div class="pl-empty">
        Belum ada build{{ $heroId ? ' untuk hero ini' : '' }}. Susun build favoritmu lewat panel “Bagikan build” di atas{{ auth()->check() ? '' : ' setelah masuk' }}.
      </div>
    @endif
  @endforelse

  @include('partials.pager', ['p' => $builds])


{{-- ============ Modal pilih item ============ --}}
@auth
<dialog class="bd-modal" id="itemModal" aria-labelledby="itemModalTitle">
  <div class="bd-mhd">
    <h2 id="itemModalTitle">Pilih item untuk slot <span id="slotNo"></span></h2>
    <button type="button" class="bd-close" id="itemClose" aria-label="Tutup">×</button>
  </div>
  <div class="bd-mbody">
    <div class="bd-mtools">
      <input type="search" id="itemQ" class="pl-in" placeholder="Cari item…">
      <select id="itemCat" class="pl-sel"><option value="">Semua kategori</option></select>
    </div>
    <div class="pick-grid" id="pickGrid"></div>
  </div>
</dialog>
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
  // modal memakai <dialog> (layout ini tidak memuat Bootstrap JS); antarmuka show()/hide() sama seperti bootstrap.Modal
  const dlg = $('itemModal');
  const modal = { show() { dlg.showModal(); }, hide() { dlg.close(); } };
  $('itemClose').addEventListener('click', () => modal.hide());
  dlg.addEventListener('click', e => { if (e.target === dlg) modal.hide(); });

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
    if (!grid.children.length) grid.innerHTML = '<div class="pl-note" style="padding:8px">Item tidak ditemukan.</div>';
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
// helper fetch JSON dengan CSRF (layout player tidak menyediakan window.api)
window.api = window.api || async function (url, method = 'GET', body = null) {
  const res = await fetch(url, {
    method,
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: body ? JSON.stringify(body) : null
  });
  let data = null;
  try { data = await res.json(); } catch (e) {}
  if (!res.ok) {
    const msg = (data && (data.message || Object.values(data.errors || {}).flat()[0])) || ('Terjadi kesalahan (' + res.status + ')');
    throw new Error(msg);
  }
  return data;
};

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