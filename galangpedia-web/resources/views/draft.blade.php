<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Simulasi Draft — MolePedia</title>
  <link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/draft.css') }}?v={{ filemtime(public_path('css/draft.css')) }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body class="dr">

<header class="dr-top">
  <a href="{{ route('home') }}" class="dr-btn" aria-label="Beranda"><svg viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></svg><span class="lbl">Beranda</span></a>
  <a href="{{ route('home') }}" class="dr-logo">Mole<span>Pedia</span></a>
  @auth
    @php $nama = auth()->user()->username ?? auth()->user()->name; @endphp
    <div class="dr-auth"><a href="{{ route('profile.edit') }}" class="dr-btn"><span class="dr-avatar">{{ strtoupper(mb_substr($nama, 0, 1)) }}</span><span class="uname">{{ $nama }}</span></a></div>
  @else
    <div class="dr-auth">
      <a href="{{ route('login') }}" class="dr-btn">Masuk</a>
      <a href="{{ route('register') }}" class="dr-btn fill">Daftar</a>
    </div>
  @endauth
</header>

<main class="dr-main">
  <section class="dr-card dr-banner">
    <div class="txt">
      <span class="dr-tag">Fitur unggulan</span>
      <h1>Simulasi draft</h1>
      <p>Latih pick seperti turnamen. Susun komposisi tim, uji strategi, dan lihat peluang menang timmu.</p>
      <div class="acts">
        <button class="dr-btn fill" id="newDraft"><svg viewBox="0 0 24 24"><path d="M7 4l13 8-13 8z"/></svg>Mulai draft baru</button>
        <button class="dr-btn" id="rules" data-bs-toggle="modal" data-bs-target="#ruleModal">Atur aturan</button>
      </div>
    </div>
    <img src="{{ asset('img/draft_pick.jpg') }}" alt="Ilustrasi hero MLBB">
  </section>

  <section class="dr-card dr-arena-card" id="arena">
    <div class="dr-win">
      <div class="hd"><small>Persentase kemenangan</small><span class="dr-pill" id="pill">Memuat…</span></div>
      <div class="row2">
        <div class="side me"><span class="num"><span id="pm">50</span>%</span><span class="nm">Tim Biru</span></div>
        <div class="dr-bar"><div id="bar" style="width:50%"></div><div id="bar2"></div></div>
        <div class="side en"><span class="nm">Tim Merah</span><span class="num"><span id="pe">50</span>%</span></div>
      </div>
    </div>

    <div class="dr-arena">
      <div class="dr-col"><div class="dr-team me"><i></i>Tim Biru</div><div class="dr-col" id="me"></div></div>
      <div class="dr-col" style="min-width:0">
        <div class="dr-chips" id="chips"></div>
        <input id="q" class="dr-q" placeholder="Cari hero untuk di-pick" aria-label="Cari hero">
        <div class="dr-grid" id="grid"></div>
      </div>
      <div class="dr-col"><div class="dr-team en">Tim Merah<i></i></div><div class="dr-col" id="en"></div></div>
    </div>

    <div class="dr-act">
      <button class="dr-btn" id="undo"><svg viewBox="0 0 24 24"><path d="M9 14L4 9l5-5"/><path d="M4 9h10a6 6 0 010 12h-3"/></svg>Urungkan</button>
      <button class="dr-btn" id="reset"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 109-9 9 9 0 00-7 3.4M3 4v5h5"/></svg>Reset</button>
      <button class="dr-btn" id="rand"><svg viewBox="0 0 24 24"><path d="M16 3h5v5M4 20L21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/></svg>Acak hero</button>
      <button class="dr-btn sun" id="save"><svg viewBox="0 0 24 24"><path d="M5 3h12l4 4v14H5z"/><path d="M8 3v6h8V3M8 21v-7h8v7"/></svg>Simpan draft</button>
      <button class="dr-btn fill push" id="lock" disabled><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg><span id="lockTxt">Kunci pilihan</span></button>
    </div>
  </section>

  <section class="dr-card dr-panel" id="sugCard">
    <h2>Saran untuk pick kamu</h2>
    <div class="small text-secondary mt-1" id="open"></div>
    <div id="sug"></div>
  </section>

  <!-- Build Item: muncul setelah 10 hero terpilih, hanya untuk tim kamu -->
    <div class="dr-card dr-panel" id="teamBuild" style="display:none"><div class="tb-in">
      <h2>Build Item Tim Kamu</h2>
      <div class="small text-secondary mb-2">Pilih hero tim kamu untuk mengatur equipment-nya.</div>
      <div class="row row-cols-3 row-cols-sm-5 g-1 mb-3" id="bTeam"></div>
      <div id="builder">
        <div class="d-flex flex-wrap align-items-center gap-3 mb-3 bh-head">
          <span id="bhPic"></span>
          <div style="min-width:0"><div class="h5 mb-0" id="bhName"></div><div class="small text-secondary" id="bhInfo"></div></div>
          <div class="ms-auto d-flex flex-wrap gap-2 bh-acts">
            <button class="btn btn-sm btn-outline-primary" id="bRec">Build rekomendasi</button>
            <button class="btn btn-sm btn-outline-danger" id="bClear">Kosongkan</button>
          </div>
        </div>
        <div class="eq-bar">
          <div class="d-flex flex-wrap gap-3 gap-md-4 align-items-end eq-groups">
            <div class="eq-grp"><div class="eq-label">Equipment</div><div class="d-flex flex-wrap gap-2 gap-sm-3 eq-slots" id="mainSlots"></div></div>
            <div class="eq-grp"><div class="eq-label">Equipment Cadangan</div><div class="d-flex flex-wrap gap-2 gap-sm-3 eq-slots" id="backSlots"></div></div>
          </div>
          <div class="mt-3 d-flex align-items-center"><span class="coin">S</span><b id="bTotal">0</b>
            <span class="ms-2 small" style="opacity:.75">total harga 6 equipment utama</span></div>
          <div class="small mt-1" id="bMsg" style="opacity:.85"></div>
        </div>
        <div class="mt-3"><div class="fw-semibold mb-1">Total atribut</div><div class="small" id="bStats"></div></div>
      </div>
    </div></div>

</main>

<!-- ===================== MODAL ATUR ATURAN ===================== -->
<div class="modal fade" id="ruleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border:3px solid #1A1530;border-radius:20px;box-shadow:6px 6px 0 #1A1530">
    <div class="modal-header border-0"><h5 class="modal-title" style="font-family:'Lexend Mega',sans-serif">Atur aturan</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
    <div class="modal-body pt-0">
      <p class="text-secondary small">Pilih urutan pick. Mengubahnya akan mengulang draft dari awal.</p>
      <div class="dr-rule">
        <button class="dr-btn on" id="first">First pick</button>
        <button class="dr-btn" id="second">Second pick</button>
      </div>
    </div>
  </div></div>
</div>

<!-- ===================== MODAL DAFTAR EQUIPMENT ===================== -->
<div class="modal fade" id="eqModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content eq-modal">
    <div class="modal-header border-0 justify-content-center position-relative">
      <h5 class="modal-title">Daftar Equipment</h5>
      <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body pt-0">
      <ul class="eq-tabs" id="eqTabs"></ul>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="eq-grid" id="eqGrid"></div>
          <div class="form-check mt-3 small"><input class="form-check-input" type="checkbox" id="eqBasic">
            <label class="form-check-label" for="eqBasic">Tampilkan juga item dasar / komponen</label></div>
        </div>
        <div class="col-md-6 eq-detail" id="eqDetail"></div>
      </div>
    </div>
  </div></div>
</div>


<div class="dr-toast" id="toast" role="status" aria-live="polite"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const BASE = "{{ url('/') }}/";
const csrf = document.querySelector('meta[name=csrf-token]').content;
const $ = id => document.getElementById(id);
const SAVE_KEY = 'mlbbpedia.draft.v1';
const ROLES = ['Semua', 'Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support'];
let heroes = [], heroMap = {}, picks = [], first = true, state = null, selected = null, roleF = 'Semua';
const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
const ini = n => esc(String(n).charAt(0).toUpperCase());

async function load() {
  $('chips').innerHTML = ROLES.map(r => `<button class="dr-chip ${r === roleF ? 'on' : ''}" data-role="${r}">${r}</button>`).join('');
  try {
    const res = await fetch(BASE + 'draft/heroes', {headers: {'Accept': 'application/json'}});
    const data = await res.json();
    if (!res.ok || !Array.isArray(data)) {
      const msg = (data && data.detail) || 'Gagal memuat daftar hero dari service Python.';
      $('pill').textContent = msg;
      $('grid').innerHTML = `<div class="dr-empty">${esc(msg)}</div>`;
      return;
    }
    heroes = data;
  } catch (e) {
    const msg = 'Gagal menghubungi server saat memuat daftar hero.';
    $('pill').textContent = msg;
    $('grid').innerHTML = `<div class="dr-empty">${esc(msg)}</div>`;
    return;
  }
  heroMap = Object.fromEntries(heroes.map(h => [h.name, h]));
  loadItems();
  try {
    const s = JSON.parse(localStorage.getItem(SAVE_KEY) || 'null');
    if (s && Array.isArray(s.picks) && s.picks.every(n => heroMap[n])) { first = !!s.first; picks = s.picks; syncRule(); if (picks.length) toast('Draft tersimpan dipulihkan'); }
  } catch (e) {}
  await refresh();
}

async function refresh() {
  try {
    const res = await fetch(BASE + 'draft/analyze', {
      method: 'POST',
      headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
      body: JSON.stringify({first_pick: first, picks})
    });
    const data = await res.json();
    if (!res.ok) {
      const msg = (data && data.detail) || 'Gagal menghubungi service Python';
      if (!state) $('pill').textContent = msg;
      toast(msg);
      if (picks.length) picks.pop();
      return;
    }
    state = data;
    if (state.source && state.source !== 'database') toast('Memakai data bawaan: ' + state.source);
    render();
  } catch (e) {
    if (!state) $('pill').textContent = 'Gagal menghubungi service Python';
    toast('Gagal menghubungi service Python');
    if (picks.length) picks.pop();
  }
}

function toast(msg) {
  const t = $('toast'); t.textContent = msg; t.classList.add('on');
  clearTimeout(toast.t); toast.t = setTimeout(() => t.classList.remove('on'), 2200);
}
function syncRule() {
  $('first').classList.toggle('on', first); $('second').classList.toggle('on', !first);
}

// gambar hero oval (dipakai di saran & Build Item); kalau file tidak ada, gambar disembunyikan
function pic(name, size) {
  const h = heroMap[name];
  if (!h || !h.image) return '';
  return `<span class="ov ${size}"><img src="${BASE}${h.image}" alt="${esc(name)}" loading="lazy" onerror="this.style.visibility='hidden'"></span>`;
}
// gambar persegi panjang: huruf awal tampil sebagai cadangan kalau gambar tidak ada
const img = n => heroMap[n] && heroMap[n].image
  ? `<img src="${BASE}${heroMap[n].image}" alt="${esc(n)}" loading="lazy" onerror="this.remove()">` : '';

function slots(side, names, total, isTurn) {
  let h = '';
  for (let i = 0; i < total; i++) {
    const n = names[i], cur = isTurn && i === names.length;
    h += n
      ? `<div class="dr-slot ${side}"><span class="dr-th" data-i="${ini(n)}">${img(n)}</span><div><small>Pick ${i + 1}</small><b>${esc(n)}</b><em>${heroMap[n] ? heroMap[n].role : ''}</em></div></div>`
      : `<div class="dr-slot ${side} emp ${cur ? 'cur' : ''}"><span class="dr-th ph" data-i="?"></span><div><small>Pick ${i + 1}</small><b>${cur ? 'Sedang memilih…' : 'Kosong'}</b></div></div>`;
  }
  return h;
}

function renderGrid() {
  const q = $('q').value.toLowerCase(), s = state;
  const list = heroes.filter(h => (roleF === 'Semua' || h.role === roleF) && h.name.toLowerCase().includes(q));
  $('grid').innerHTML = list.length ? list.map(h => {
    const mine = s.me.includes(h.name), foe = s.enemy.includes(h.name);
    const cls = mine ? 'me' : foe ? 'en' : (selected === h.name ? 'sel' : '');
    return `<button class="dr-hero ${cls}" data-p="${esc(h.name)}" title="${esc(h.name)} (${h.role})" ${mine || foe || s.done ? 'disabled' : ''}>
      <span class="dr-im" data-i="${ini(h.name)}">${img(h.name)}</span><span class="lb"><b>${esc(h.name)}</b><em>${h.role}</em></span></button>`;
  }).join('') : '<div class="dr-empty">Hero tidak ditemukan.</div>';
}

function render() {
  const s = state;
  if (selected && (picks.includes(selected) || s.done)) selected = null;
  $('me').innerHTML = slots('me', s.me, 5, s.turn === 'ME');
  $('en').innerHTML = slots('en', s.enemy, 5, s.turn === 'EN');
  $('pm').textContent = s.win_probability.toFixed(1);
  $('pe').textContent = (100 - s.win_probability).toFixed(1);
  $('bar').style.width = s.win_probability + '%';
  $('pill').textContent = s.done ? 'Draft selesai · estimasi akhir'
    : `Giliran Tim ${s.turn === 'ME' ? 'Biru (kamu)' : 'Merah (musuh)'} · pilih ${s.picks_this_turn} hero · Pick ${s.pick_number} dari 10`;
  $('lock').disabled = !selected || s.done;
  $('lockTxt').textContent = selected ? `Kunci ${selected}` : 'Kunci pilihan';

  $('sugCard').style.display = s.turn === 'ME' && !s.done ? 'block' : 'none';
  $('open').textContent = 'Lane belum terisi: ' + (s.open_lanes.join(', ') || 'semua terisi');
  $('sug').innerHTML = s.suggestions.map(x => `
    <button class="dr-sg" data-p="${esc(x.hero)}">
      ${pic(x.hero, 's3')}
      <div><b>${esc(x.hero)}</b> <span class="sub">${x.role} · estimasi menang ${x.score}%</span><br>
      <span class="sub">
        ${x.fills_lanes.length ? 'Mengisi ' + x.fills_lanes.join('/') + '. ' : ''}
        ${x.strong_against.length ? 'Unggul vs ' + x.strong_against.join(', ') + '. ' : ''}
        ${x.weak_against.length ? 'Rawan vs ' + x.weak_against.join(', ') + '.' : ''}
      </span></div></button>`).join('');
  renderGrid();
  renderTeamBuild();
}

/* ===================== BUILD ITEM ===================== */
const TAB_LIST = ['Attack', 'Magic', 'Defense', 'Movement', 'Jungle', 'Roam'];
let items = [], itemMap = {}, bHero = null, bState = {}, curSlot = null, curTab = 'Attack', selItem = null;
const eqModal = new bootstrap.Modal($('eqModal'));

async function loadItems() {
  try {
    items = await (await fetch(BASE + 'draft/items')).json();
    if (!Array.isArray(items)) items = [];
  } catch (e) { items = []; }
  itemMap = Object.fromEntries(items.map(i => [i.id, i]));
  if (!items.length) $('bMsg').textContent = 'Data item kosong: pastikan service Python terhubung ke database (cek /health).';
}

const stateOf = h => (bState[h] = bState[h] || {main: Array(6).fill(null), back: Array(2).fill(null)});

function ipic(item) {
  return `<span class="it"><img src="${BASE}${item.image}" alt="${esc(item.name)}" loading="lazy" onerror="this.style.visibility='hidden'"></span>`;
}

// Build Item hanya muncul setelah 10 hero terpilih, dan hanya untuk hero tim sendiri
function renderTeamBuild() {
  const box = $('teamBuild');
  if (!state || !state.done) { box.style.display = 'none'; return; }
  box.style.display = 'block';
  if (!state.me.includes(bHero)) bHero = state.me[0];
  $('bTeam').innerHTML = state.me.map(n => `
    <div class="col"><button class="hero-tile ${bHero === n ? 'on' : ''}" data-bh="${esc(n)}" title="${esc(heroMap[n] ? heroMap[n].role : '')}">
      ${pic(n, 's4')}<span class="nm">${esc(n)}</span></button></div>`).join('');
  renderBuilder();
}

function slotHTML(grp, idx, id) {
  const it = id ? itemMap[id] : null;
  return `<div style="position:relative"><button class="eq-slot" data-slot="${grp}:${idx}" title="${it ? esc(it.name) : 'Pilih equipment'}">
    ${it ? ipic(it) : '+'}</button>${it ? `<button class="eq-x" data-clear="${grp}:${idx}" title="Hapus">×</button>` : ''}</div>`;
}

function renderBuilder() {
  if (!bHero) { $('builder').style.display = 'none'; return; }
  const st = stateOf(bHero), h = heroMap[bHero];
  $('builder').style.display = 'block';
  $('bhPic').innerHTML = pic(bHero, 's4');
  $('bhName').textContent = bHero;
  $('bhInfo').textContent = h ? h.role : '';
  $('mainSlots').innerHTML = st.main.map((id, i) => slotHTML('main', i, id)).join('');
  $('backSlots').innerHTML = st.back.map((id, i) => slotHTML('back', i, id)).join('');
  const chosen = st.main.filter(Boolean).map(id => itemMap[id]).filter(Boolean);
  $('bTotal').textContent = chosen.reduce((a, i) => a + i.price, 0).toLocaleString('id-ID');
  // jumlahkan atribut yang berformat "+30 Nama" / "+15% Nama"
  const sum = {};
  chosen.forEach(i => i.stats.forEach(s => {
    const m = s.match(/^([+-]?\d+(?:\.\d+)?)(%?)\s+(.+)$/);
    if (!m) return;
    const k = m[3] + '|' + m[2];
    sum[k] = (sum[k] || 0) + parseFloat(m[1]);
  }));
  const keys = Object.keys(sum);
  $('bStats').innerHTML = keys.length
    ? keys.map(k => { const [n, u] = k.split('|'); return `<span class="badge text-bg-secondary me-1 mb-1">+${+sum[k].toFixed(1)}${u} ${esc(n)}</span>`; }).join('')
    : '<span class="text-secondary">Belum ada item dipilih.</span>';
}

function openPicker(slot) {
  curSlot = slot; selItem = null; $('eqBasic').checked = false;
  const [grp, idx] = slot.split(':');
  const cur = stateOf(bHero)[grp === 'main' ? 'main' : 'back'][+idx];
  if (cur && itemMap[cur]) { selItem = itemMap[cur]; curTab = selItem.tabs[0] || curTab; }
  renderPicker(); eqModal.show();
}

function renderPicker() {
  $('eqTabs').innerHTML = TAB_LIST.map(t => `<li><button class="eq-tab ${t === curTab ? 'on' : ''}" data-tab="${t}">${t}</button></li>`).join('');
  const basic = $('eqBasic').checked;
  const used = new Set(stateOf(bHero).main.filter(Boolean));
  const list = items.filter(i => i.tabs.includes(curTab) && (basic || i.final));
  $('eqGrid').innerHTML = list.length ? list.map(i => `
    <button class="pick ${selItem && selItem.id === i.id ? 'sel' : ''}" data-item="${i.id}" title="${esc(i.name)}">
      ${ipic(i)}${used.has(i.id) ? '<span class="tick">✓</span>' : ''}</button>`).join('')
    : '<div class="text-center w-100" style="grid-column:1/-1;opacity:.7">Tidak ada item di tab ini.</div>';
  renderDetail('');
}

function renderDetail(msg) {
  const i = selItem;
  if (!i) { $('eqDetail').innerHTML = '<div style="opacity:.7">Ketuk salah satu item untuk melihat detailnya.</div>'; return; }
  $('eqDetail').innerHTML = `
    <h5>${esc(i.name)}</h5>
    <div class="mb-2"><span class="coin">S</span>${i.price.toLocaleString('id-ID')}</div>
    <div>${i.stats.map(s => `<div class="stat">${esc(s)}</div>`).join('')}</div>
    ${i.passive ? `<div class="pas"><b>${esc(i.passive_name || 'Pasif')}:</b> ${esc(i.passive)}</div>`
      : (i.passive_name ? `<div class="pas"><b>${esc(i.passive_name)}</b></div>` : '')}
    <div class="eq-msg mt-3" id="eqMsg">${esc(msg)}</div>
    <button class="btn btn-primary mt-1" id="eqEquip">Pasang di slot ini</button>`;
}

const kindOf = i => i.tabs.includes('Movement') ? 'boots' : (i.tabs.includes('Jungle') || i.tabs.includes('Roam') ? 'jr' : '');

function equip() {
  if (!selItem || !curSlot) return;
  const [grp, idx] = curSlot.split(':'), st = stateOf(bHero), i = selItem;
  if (grp === 'main') {
    const others = st.main.map((id, n) => (n === +idx || !id) ? null : itemMap[id]).filter(Boolean);
    if (others.some(o => o.id === i.id)) return renderDetail('Item ini sudah ada di slot lain.');
    const k = kindOf(i);
    if (k && others.some(o => kindOf(o) === k))
      return renderDetail(k === 'boots' ? 'Hanya boleh satu sepatu.' : 'Hanya boleh satu item Jungle atau Roam.');
    if (k === 'jr' && others.some(o => kindOf(o) === 'jr')) return renderDetail('Hanya boleh satu item Jungle atau Roam.');
    st.main[+idx] = i.id;
  } else st.back[+idx] = i.id;
  eqModal.hide(); renderBuilder();
}

async function recommend() {
  if (!bHero) return;
  $('bMsg').textContent = 'Memuat build rekomendasi…';
  try {
    const res = await fetch(BASE + 'draft/builds?hero=' + encodeURIComponent(bHero));
    const list = await res.json();
    if (!Array.isArray(list) || !list.length) { $('bMsg').textContent = 'Belum ada build rekomendasi untuk hero ini di database.'; return; }
    const st = stateOf(bHero), ids = list[0].items.filter(id => itemMap[id]).slice(0, 6);
    st.main = Array(6).fill(null); ids.forEach((id, n) => st.main[n] = id);
    $('bMsg').textContent = 'Memakai: ' + list[0].name;
    renderBuilder();
  } catch (e) { $('bMsg').textContent = 'Gagal memuat build rekomendasi.'; }
}


function clearAll() { picks = []; selected = null; bState = {}; bHero = null; }
function lockPick() {
  if (!selected || !state || state.done || picks.length >= 10 || picks.includes(selected)) return;
  picks.push(selected); selected = null; refresh();
}
function randomPick() {
  if (!state || state.done) return;
  const q = $('q').value.toLowerCase();
  const pool = heroes.filter(h => !picks.includes(h.name) && (roleF === 'Semua' || h.role === roleF) && h.name.toLowerCase().includes(q));
  if (!pool.length) return toast('Tidak ada hero yang bisa diacak');
  selected = pool[Math.floor(Math.random() * pool.length)].name;
  render();
  const el = $('grid').querySelector('.sel'); if (el) el.scrollIntoView({block: 'nearest'});
}

document.addEventListener('click', e => {
  const t = e.target;
  // --- Build Item
  const bh = t.closest('[data-bh]');
  if (bh) { bHero = bh.dataset.bh; $('bMsg').textContent = ''; renderTeamBuild(); return; }
  const cl = t.closest('[data-clear]');
  if (cl) { const [g, n] = cl.dataset.clear.split(':'); stateOf(bHero)[g][+n] = null; renderBuilder(); return; }
  const sl = t.closest('[data-slot]');
  if (sl) { openPicker(sl.dataset.slot); return; }
  const tb = t.closest('[data-tab]');
  if (tb) { curTab = tb.dataset.tab; renderPicker(); return; }
  const it = t.closest('[data-item]');
  if (it) { selItem = itemMap[it.dataset.item]; renderPicker(); renderDetail(''); return; }
  if (t.closest('#eqEquip')) { equip(); return; }
  if (t.closest('#bRec')) { recommend(); return; }
  if (t.closest('#bClear')) { if (bHero) { bState[bHero] = null; renderBuilder(); } return; }
  // --- Simulasi draft
  const chip = t.closest('[data-role]');
  if (chip) { roleF = chip.dataset.role; document.querySelectorAll('.dr-chip').forEach(c => c.classList.toggle('on', c.dataset.role === roleF)); if (state) renderGrid(); return; }
  const b = t.closest('button'); if (!b) return;
  if (b.dataset.p) {
    if (!state || state.done || picks.includes(b.dataset.p)) return;
    selected = b.dataset.p; render();
    if (b.classList.contains('dr-sg')) $('lock').scrollIntoView({block: 'nearest'});
    return;
  }
  if (b.id === 'lock') return lockPick();
  if (b.id === 'rand') return randomPick();
  if (b.id === 'save') { localStorage.setItem(SAVE_KEY, JSON.stringify({first, picks})); toast('Draft disimpan di browser ini'); return; }
  if (b.id === 'undo') { picks.pop(); selected = null; }
  else if (b.id === 'reset' || b.id === 'newDraft') { clearAll(); localStorage.removeItem(SAVE_KEY); if (b.id === 'newDraft') $('arena').scrollIntoView({behavior: 'smooth'}); }
  else if (b.id === 'first' || b.id === 'second') {
    first = b.id === 'first'; clearAll(); localStorage.removeItem(SAVE_KEY); syncRule();
    bootstrap.Modal.getInstance($('ruleModal'))?.hide();
  } else return;
  refresh();
});
document.addEventListener('dblclick', e => {
  if (e.target.closest('[data-item]')) equip();
  else if (e.target.closest('.dr-hero:not(:disabled)')) lockPick();
});
$('eqBasic').addEventListener('change', renderPicker);
$('q').addEventListener('input', () => state && renderGrid());
load();

// alamat lama ensiklopedia (/draft#ensiklopedia atau #hero-<id>) diarahkan ke halaman barunya
if (/^#(ensiklopedia|hero-\d+)$/.test(location.hash)) location.replace(BASE + 'heroes' + location.hash);
</script>
</body>
</html>
