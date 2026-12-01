@extends('layouts.joki')
@section('title', 'Joki Rank')

@section('content')
@php
  $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
  $oldHeroes = old('heroes', []);
@endphp

<h1 class="h3 fw-bold mb-1">Joki Rank Mobile Legends</h1>
<p class="mb-4" style="color:var(--jk-mute)">Pilih paket bintang, isi data akun, lalu bayar lewat Midtrans (mode simulasi).</p>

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
  <section class="jk-panel">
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
@endsection

@push('scripts')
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
