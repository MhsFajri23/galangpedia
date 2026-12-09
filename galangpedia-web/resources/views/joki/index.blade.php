@extends('layouts.joki')
@section('title', 'Joki Rank')

@section('content')
@php
  $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
  $oldHeroes = old('heroes', []);
@endphp

{{-- HERO: card dengan foto --}}
<section class="jk-card jk-hero">
  <div class="txt">
    <span class="jk-tag">Layanan unggulan</span>
    <h1>Joki Rank Mobile Legends</h1>
    <p>Pilih paket bintang, isi data akun, lalu bayar lewat Midtrans (mode simulasi).</p>
    <a href="#ulasan" class="jk-ratelink">
      @if ($summary['total'])
        @include('joki.partials.stars', ['value' => $summary['average']])
        <strong>{{ number_format($summary['average'], 1, ',', '.') }}</strong>
        <span>· {{ number_format($summary['total'], 0, ',', '.') }} ulasan pembeli</span>
      @else
        <span>Belum ada ulasan pembeli</span>
      @endif
    </a>
    <div class="acts">
      <a class="jk-pill jk-pill-main" href="#paket"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4l13 8-13 8z"/></svg>Pilih paket</a>
      <a class="jk-pill" href="#ulasan">Lihat ulasan</a>
    </div>
  </div>
  <img src="{{ asset('img/draft_pick.jpg') }}" alt="Ilustrasi hero Mobile Legends" width="740" height="415">
</section>

@guest
  <div class="jk-alert warn d-flex flex-wrap align-items-center gap-3">
    <span class="me-auto">Untuk memesan kamu harus masuk ke akun website ini dulu (bukan akun game).</span>
    <a class="jk-btn" style="padding:6px 18px;font-size:15px" href="{{ route('login') }}">Masuk dulu</a>
  </div>
@endguest

@if (! $midtransReady)
  <div class="jk-alert warn">Pembayaran belum aktif. Isi <code>MIDTRANS_SERVER_KEY</code> dan <code>MIDTRANS_CLIENT_KEY</code> (sandbox) di file <code>.env</code>, lalu jalankan <code>php artisan config:clear</code>.</div>
@endif

@if ($errors->any())
  <div class="jk-alert bad">Ada isian yang belum benar. Cek pesan merah di bawah kolom.</div>
@endif

<form method="POST" action="{{ route('joki.store') }}" id="jokiForm" autocomplete="off">
  @csrf

  {{-- 1. DATA AKUN --}}
  <section class="jk-panel">
    <div class="jk-head"><div class="jk-num">1</div><div class="t">Masukkan data akun game</div></div>
    <div class="jk-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="jk-l" for="login_via">Login via</label>
          <select class="jk-sel" id="login_via" name="login_via" required>
            <option value="">Pilih login via</option>
            @foreach ($loginVia as $v)<option value="{{ $v }}" @selected(old('login_via') === $v)>{{ $v }}</option>@endforeach
          </select>
          @error('login_via')<div class="jk-err">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="jk-l" for="game_identity">User ID &amp; Nickname</label>
          <input class="jk-in" id="game_identity" name="game_identity" maxlength="60" placeholder="Contoh: 12345678 (1234) / NamaKamu" value="{{ old('game_identity') }}" required>
          @error('game_identity')<div class="jk-err">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="jk-l" for="account_login">Email / No. HP / Moonton ID</label>
          <input class="jk-in" id="account_login" name="account_login" maxlength="120" placeholder="Akun yang dipakai login game" value="{{ old('account_login') }}" required>
          @error('account_login')<div class="jk-err">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="jk-l" for="account_password">Password akun game</label>
          <input class="jk-in" type="password" id="account_password" name="account_password" maxlength="100" placeholder="Password login game" autocomplete="new-password" required>
          @error('account_password')<div class="jk-err">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="jk-l" for="heroInput">Request hero (minimal 3)</label>
          <div class="jk-chips" id="chips">
            <input id="heroInput" list="heroList" placeholder="Ketik nama hero lalu Enter">
          </div>
          <datalist id="heroList">@foreach ($heroes as $h)<option value="{{ $h }}">@endforeach</datalist>
          <div class="jk-hint"><span id="heroCount">0</span> hero dipilih</div>
          @error('heroes')<div class="jk-err">{{ $message }}</div>@enderror
          @error('heroes.*')<div class="jk-err">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="jk-l" for="note">Catatan untuk penjoki</label>
          <input class="jk-in" id="note" name="note" maxlength="500" placeholder="Contoh: jangan main jam 19.00–21.00" value="{{ old('note') }}">
          @error('note')<div class="jk-err">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="jk-info">Pastikan data akun benar. Password hanya dipakai selama pengerjaan, disimpan terenkripsi, dan dihapus otomatis saat pesanan selesai atau batal.</div>
    </div>
  </section>

  {{-- 2. PAKET --}}
  <section class="jk-panel" id="paket">
    <div class="jk-head"><div class="jk-num">2</div><div class="t">Pilih paket</div></div>
    <div class="jk-body">
      <div class="jk-filter" id="rankFilter">
        <button type="button" class="on" data-rank="">Semua</button>
        @foreach ($ranks as $r)<button type="button" data-rank="{{ $r }}">{{ $r }}</button>@endforeach
      </div>
      <div class="jk-pkgs">
        @foreach ($packages as $p)
          <label class="jk-pkg" data-rank="{{ $p->rank_group }}">
            <input type="radio" name="joki_package_id" value="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ $p->price }}" @checked(old("joki_package_id") == $p->id) required>
            <span class="tick" aria-hidden="true">✓</span>
            <span class="top">
              <span class="jk-rank r-{{ $p->rank_group }}">{{ $p->rank_group }}</span>
              <span class="nm d-block">{{ $p->name }}</span>
              <span class="pr d-block">{{ $rp($p->price) }}</span>
              <span class="old">{{ $rp($p->original_price) }}</span>
            </span>
            <span class="bot"><span class="jk-disc">Hemat {{ $p->discountPercent() }}%</span></span>
          </label>
        @endforeach
      </div>
      @error('joki_package_id')<div class="jk-err mt-2">{{ $message }}</div>@enderror
    </div>
  </section>

  {{-- 3. KONTAK --}}
  <section class="jk-panel">
    <div class="jk-head"><div class="jk-num">3</div><div class="t">Kontak</div></div>
    <div class="jk-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="jk-l" for="whatsapp">Nomor WhatsApp</label>
          <input class="jk-in" id="whatsapp" name="whatsapp" inputmode="tel" maxlength="16" placeholder="081234567890" value="{{ old('whatsapp') }}" required>
          <div class="jk-hint">Dipakai penjoki untuk kabar pengerjaan.</div>
          @error('whatsapp')<div class="jk-err">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="jk-l">Akun website</label>
          <div class="jk-in" style="opacity:.8">@auth {{ auth()->user()->username }} · {{ auth()->user()->email }} @else Belum masuk @endauth</div>
        </div>
      </div>
    </div>
  </section>

  <div class="jk-sum">
    <div class="me-auto">
      <div id="sumName" style="color:var(--jk-mute)">Belum ada paket dipilih</div>
      <div class="tot" id="sumTotal">Rp 0</div>
    </div>
    @auth
      <button class="jk-btn" id="submitBtn" @disabled(! $midtransReady)>Pesan &amp; bayar</button>
    @else
      <a class="jk-btn" href="{{ route('login') }}">Masuk untuk memesan</a>
    @endauth
  </div>
</form>

{{-- ULASAN: carousel berputar tanpa batas, 50 terbaru; ulasan baru masuk sendiri di depan --}}
<section class="jk-panel" id="ulasan">
  <div class="jk-head"><div class="jk-num">★</div><div class="t">Ulasan pembeli</div></div>
  <div class="jk-body" id="reviewRoot" data-url="{{ route('joki.reviews') }}" data-max="{{ $maxReviews }}"
       data-latest="{{ $reviews->first()?->id ?? 0 }}">
    <div id="reviewSummary">@include('joki.partials.review-summary', ['summary' => $summary])</div>

    <p id="reviewEmpty" class="mb-0 text-center py-3" style="color:var(--jk-mute)" @if ($reviews->isNotEmpty()) hidden @endif>
      Belum ada ulasan. Setelah pesananmu selesai, kamu bisa jadi yang pertama memberi bintang.
    </p>

    <div class="jk-marq" id="reviewMarq" @if ($reviews->isEmpty()) hidden @endif>
      <div class="jk-marq-view" id="reviewView" role="region" aria-label="Ulasan pembeli terbaru" tabindex="0">
        <div class="jk-marq-track" id="reviewTrack">
          <div class="jk-marq-set" id="reviewSet">@include('joki.partials.review-items', ['reviews' => $reviews])</div>
        </div>
      </div>
      <div class="text-center">
        <button type="button" class="jk-pill jk-marq-btn" id="reviewPause" aria-pressed="false">Jeda</button>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
// Ulasan: carousel berputar tanpa batas (maks. 50 terbaru). Ulasan baru masuk otomatis di depan.
(() => {
  const root = document.getElementById('reviewRoot');
  if (!root) return;
  const marq = document.getElementById('reviewMarq'), view = document.getElementById('reviewView');
  const track = document.getElementById('reviewTrack'), set = document.getElementById('reviewSet');
  const box = document.getElementById('reviewSummary'), empty = document.getElementById('reviewEmpty');
  const pause = document.getElementById('reviewPause');
  const url = root.dataset.url, max = parseInt(root.dataset.max, 10), SPEED = 55;   // px per detik
  let latest = parseInt(root.dataset.latest, 10) || 0;

  // Gandakan rangkaian kartu secukupnya supaya putarannya mulus. Bila semua kartu muat di layar, tidak berputar.
  function build() {
    track.querySelectorAll('.jk-marq-clone').forEach(n => n.remove());
    marq.classList.remove('is-static');
    if (!set.children.length || marq.hidden) return;
    const setW = set.offsetWidth, viewW = view.clientWidth;
    if (setW <= viewW) { marq.classList.add('is-static'); return; }
    const copies = Math.max(2, Math.ceil(viewW / setW) + 1);
    for (let i = 1; i < copies; i++) {
      const c = set.cloneNode(true);
      c.removeAttribute('id'); c.classList.add('jk-marq-clone'); c.setAttribute('aria-hidden', 'true');
      track.appendChild(c);
    }
    track.style.setProperty('--copies', copies);
    track.style.setProperty('--dur', (setW / SPEED).toFixed(1) + 's');
  }

  pause.addEventListener('click', () => {
    const on = marq.classList.toggle('is-paused');
    pause.setAttribute('aria-pressed', on ? 'true' : 'false');
    pause.textContent = on ? 'Putar' : 'Jeda';
  });

  let timer = null;
  if ('ResizeObserver' in window) {
    new ResizeObserver(() => { clearTimeout(timer); timer = setTimeout(build, 150); }).observe(view);
  }
  window.addEventListener('load', build);
  build();

  // ulasan baru: dicek tiap 30 detik (hanya saat tab terlihat)
  async function poll() {
    if (document.hidden) return;
    try {
      const res = await fetch(url + '?after=' + latest, {headers: {'Accept': 'application/json'}});
      if (!res.ok) return;
      const data = await res.json();
      if (data.latest > latest) latest = data.latest;
      if (!data.html) return;
      const tmp = document.createElement('div'); tmp.innerHTML = data.html;
      const fresh = Array.from(tmp.children); fresh.forEach(n => n.classList.add('jk-new'));
      set.prepend(...fresh);
      while (set.children.length > max) set.lastElementChild.remove();
      empty.hidden = true; marq.hidden = false;
      if (data.summary) box.innerHTML = data.summary;
      build();
    } catch (e) { /* coba lagi pada putaran berikutnya */ }
  }
  setInterval(poll, 30000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
})();
</script>
<script>
(() => {
  const heroes = @json($heroes);
  const lower = new Map(heroes.map(h => [h.toLowerCase(), h]));
  const chips = document.getElementById('chips'), input = document.getElementById('heroInput');
  const count = document.getElementById('heroCount');
  const picked = [];

  function render() {
    chips.querySelectorAll('.jk-chip, input[type=hidden]').forEach(n => n.remove());
    picked.forEach((name, i) => {
      const c = document.createElement('span'); c.className = 'jk-chip'; c.textContent = name;
      const x = document.createElement('button'); x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', 'Hapus ' + name);
      x.onclick = () => { picked.splice(i, 1); render(); };
      c.appendChild(x); chips.insertBefore(c, input);
      const h = document.createElement('input'); h.type = 'hidden'; h.name = 'heroes[]'; h.value = name; chips.appendChild(h);
    });
    count.textContent = picked.length;
  }
  function add(raw) {
    const name = lower.get(raw.trim().toLowerCase());
    if (name && !picked.includes(name) && picked.length < 10) { picked.push(name); render(); }
    input.value = '';
  }
  input.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); add(input.value); }
    if (e.key === 'Backspace' && !input.value && picked.length) { picked.pop(); render(); }
  });
  input.addEventListener('change', () => add(input.value));   // memilih dari daftar saran
  @json($oldHeroes).forEach(h => { if (lower.has(String(h).toLowerCase())) picked.push(lower.get(String(h).toLowerCase())); });
  render();

  // filter rank
  const cards = [...document.querySelectorAll('.jk-pkg')];
  document.querySelectorAll('#rankFilter button').forEach(b => b.onclick = () => {
    document.querySelectorAll('#rankFilter button').forEach(x => x.classList.toggle('on', x === b));
    cards.forEach(c => c.style.display = (!b.dataset.rank || c.dataset.rank === b.dataset.rank) ? '' : 'none');
  });

  // ringkasan
  const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  function sum() {
    const r = document.querySelector('input[name=joki_package_id]:checked');
    document.getElementById('sumName').textContent = r ? r.dataset.name : 'Belum ada paket dipilih';
    document.getElementById('sumTotal').textContent = r ? fmt(r.dataset.price) : 'Rp 0';
  }
  document.querySelectorAll('input[name=joki_package_id]').forEach(r => r.addEventListener('change', sum));
  sum();

  document.getElementById('jokiForm').addEventListener('submit', e => {
    if (picked.length < 3) {
      e.preventDefault(); input.focus();
      alert('Pilih minimal 3 hero dari daftar saran.');
      return;
    }
    const b = document.getElementById('submitBtn'); if (b) { b.disabled = true; b.textContent = 'Memproses…'; }
  });
})();
</script>
@endpush