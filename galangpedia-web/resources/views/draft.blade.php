<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>MLBB Draft Advisor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* avatar hero berbentuk oval: gambar diperbesar lalu dipotong di bagian wajah */
    .ov{display:inline-block;overflow:hidden;border-radius:50%;flex:none;background:#8883;border:2px solid #8885}
    .ov img{width:170%;max-width:none;margin-left:-35%;display:block}
    .ov.s1{width:56px;height:68px}
    .ov.s2{width:40px;height:50px}
    .ov.s3{width:46px;height:56px}
    .ov.s4{width:68px;height:82px}
    .slot-empty{width:56px;height:68px;border:2px dashed #8886;border-radius:50%;flex:none}
    .hero-btn{padding:6px;display:flex;align-items:center;gap:8px;text-align:left}
    .hero-btn:disabled .ov{filter:grayscale(1);opacity:.45}
    .hero-btn .nm{font-size:13px;line-height:1.15;display:block;font-weight:600}
    .hero-btn .rl{font-size:11px;opacity:.7;display:block}

    /* ===== tab Build Item ===== */
    .hero-tile{display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 4px;width:100%;
      background:transparent;border:1px solid transparent;border-radius:10px;cursor:pointer;color:inherit}
    .hero-tile:hover{background:#8881}
    .hero-tile.on{border-color:#0d6efd;background:#0d6efd18}
    .hero-tile .nm{font-size:12px;line-height:1.15;text-align:center;font-weight:600}
    .eq-bar{background:linear-gradient(180deg,#1f4170,#12284a);border-radius:12px;padding:16px;color:#e8f0ff}
    .eq-slot{width:76px;height:76px;border-radius:50%;border:3px solid #7f9fdc;position:relative;padding:0;
      background:radial-gradient(circle at 50% 40%,#1b4177,#0c2245);color:#fff;font-size:36px;line-height:1;
      text-shadow:0 0 8px #aef,0 0 16px #6cf;cursor:pointer;flex:none}
    .eq-slot:hover{border-color:#cfe0ff}
    .eq-slot .it{width:100%;height:100%;border:0}
    .eq-x{position:absolute;top:-6px;right:-6px;width:22px;height:22px;border-radius:50%;border:0;background:#c0392b;
      color:#fff;font-size:13px;line-height:22px;padding:0;text-shadow:none}
    .it{display:inline-block;width:64px;height:64px;border-radius:50%;overflow:hidden;border:3px solid #35507f;
      box-shadow:0 0 0 2px #0a1a38;background:#0a1a38;flex:none}
    .it img{width:100%;height:100%;object-fit:cover;display:block}
    .eq-label{font-size:12px;opacity:.8;margin-bottom:6px}
    .eq-modal{background:linear-gradient(180deg,#27507f,#16325a);color:#e8f0ff;border:2px solid #86a6dd;border-radius:12px}
    .eq-tabs{display:flex;flex-wrap:wrap;gap:4px 18px;list-style:none;padding:0;margin:0 0 14px;
      border-bottom:1px solid #86a6dd55}
    .eq-tab{background:transparent;border:0;color:#a9bde0;padding:6px 2px;font-size:15px;border-bottom:3px solid transparent}
    .eq-tab.on{color:#fff;font-weight:600;border-bottom-color:#6ec1ff;text-shadow:0 0 8px #6cf}
    .eq-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px 8px;justify-items:center;max-height:340px;overflow-y:auto;padding:4px}
    .eq-grid .pick{background:transparent;border:0;padding:2px;border-radius:50%;cursor:pointer;position:relative}
    .eq-grid .pick.sel .it{border-color:#ffe08a;box-shadow:0 0 0 2px #0a1a38,0 0 14px #ffd35c}
    .eq-grid .pick .tick{position:absolute;right:-2px;bottom:-2px;background:#2ecc71;color:#fff;border-radius:50%;
      width:20px;height:20px;font-size:12px;line-height:20px;text-align:center}
    .coin{display:inline-block;width:22px;height:22px;border-radius:50%;background:#e5b13a;color:#5a3b00;font-weight:700;
      text-align:center;line-height:22px;font-size:13px;margin-right:6px}
    .eq-detail h5{font-weight:500}
    .eq-detail .stat{font-size:15px;color:#cfe0ff}
    .eq-detail .pas{font-size:14px;color:#e3ecff;margin-top:12px}
    .eq-msg{color:#ffb3a8;font-size:13px;min-height:18px}
    .eq-modal .btn-close{filter:invert(1)}
  </style>
</head>
<body class="bg-body-tertiary">
<div class="container py-4" style="max-width:980px">
 <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
  <h1 class="h4 mb-0 me-auto">MLBB Draft Advisor</h1>
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('home') }}">&larr; Beranda</a>
 </div>

  <div class="tab-content">
  <!-- ===================== TAB 1: DRAFT PICK ===================== -->
  <div class="tab-pane fade show active" id="tabDraft">
    <div class="card mb-3"><div class="card-body d-flex flex-wrap gap-2 align-items-center">
      <div class="btn-group" role="group">
        <button class="btn btn-primary" id="first">First pick</button>
        <button class="btn btn-outline-primary" id="second">Second pick</button>
      </div>
      <button class="btn btn-outline-secondary ms-auto" id="undo">Undo</button>
      <button class="btn btn-outline-danger" id="reset">Reset</button>
    </div></div>

    <div class="card mb-3"><div class="card-body">
      <div id="status" class="fw-semibold mb-2"></div>
      <div class="d-flex justify-content-between fw-bold">
        <span class="text-primary">Tim kamu <span id="pm">50</span>%</span>
        <span class="text-danger"><span id="pe">50</span>% Musuh</span>
      </div>
      <div class="progress" style="height:22px"><div id="bar" class="progress-bar" style="width:50%"></div>
        <div id="bar2" class="progress-bar bg-danger" style="width:50%"></div></div>
    </div></div>

    <div class="row g-3 mb-3">
      <div class="col-md-6"><div class="card h-100"><div class="card-header text-primary">Tim kamu</div>
        <ul class="list-group list-group-flush" id="me"></ul></div></div>
      <div class="col-md-6"><div class="card h-100"><div class="card-header text-danger">Tim musuh</div>
        <ul class="list-group list-group-flush" id="en"></ul></div></div>
    </div>

    <!-- Build Item: muncul setelah 10 hero terpilih, hanya untuk tim kamu -->
    <div class="card mb-3" id="teamBuild" style="display:none"><div class="card-body">
      <div class="fw-semibold">Build Item Tim Kamu</div>
      <div class="small text-secondary mb-2">Pilih hero tim kamu untuk mengatur equipment-nya.</div>
      <div class="row row-cols-3 row-cols-sm-5 g-1 mb-3" id="bTeam"></div>
      <div id="builder">
        <div class="d-flex align-items-center gap-3 mb-3">
          <span id="bhPic"></span>
          <div><div class="h5 mb-0" id="bhName"></div><div class="small text-secondary" id="bhInfo"></div></div>
          <div class="ms-auto d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" id="bRec">Build rekomendasi</button>
            <button class="btn btn-sm btn-outline-danger" id="bClear">Kosongkan</button>
          </div>
        </div>
        <div class="eq-bar">
          <div class="d-flex flex-wrap gap-4 align-items-end">
            <div><div class="eq-label">Equipment</div><div class="d-flex gap-3" id="mainSlots"></div></div>
            <div><div class="eq-label">Equipment Cadangan</div><div class="d-flex gap-3" id="backSlots"></div></div>
          </div>
          <div class="mt-3 d-flex align-items-center"><span class="coin">S</span><b id="bTotal">0</b>
            <span class="ms-2 small" style="opacity:.75">total harga 6 equipment utama</span></div>
          <div class="small mt-1" id="bMsg" style="opacity:.85"></div>
        </div>
        <div class="mt-3"><div class="fw-semibold mb-1">Total atribut</div><div class="small" id="bStats"></div></div>
      </div>
    </div></div>

    <div class="card mb-3" id="sugCard"><div class="card-body">
      <div class="fw-semibold">Saran untuk pick kamu</div>
      <div class="small text-secondary mb-2" id="open"></div>
      <div class="list-group" id="sug"></div>
    </div></div>

    <div class="card"><div class="card-body">
      <input id="q" class="form-control mb-2" placeholder="Cari hero…">
      <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-2" id="grid" style="max-height:420px;overflow-y:auto"></div>
    </div></div>
  </div>

  </div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const BASE = "{{ url('/') }}/";
const csrf = document.querySelector('meta[name=csrf-token]').content;
const $ = id => document.getElementById(id);
let heroes = [], heroMap = {}, picks = [], first = true, state = null;
const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');

async function load() {
  heroes = await (await fetch('/draft/heroes')).json();
  heroMap = Object.fromEntries(heroes.map(h => [h.name, h]));
  loadItems();
  await refresh();
}

async function refresh() {
  const res = await fetch('/draft/analyze', {
    method: 'POST',
    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
    body: JSON.stringify({first_pick: first, picks})
  });
  if (!res.ok) { alert('Gagal menghubungi service Python'); picks.pop(); return; }
  state = await res.json();
  render();
}

// gambar hero berbentuk oval; kalau file tidak ada, gambar disembunyikan (nama tetap tampil)
function pic(name, size) {
  const h = heroMap[name];
  if (!h || !h.image) return '';
  return `<span class="ov ${size}"><img src="${BASE}${h.image}" alt="${esc(name)}" loading="lazy" onerror="this.style.visibility='hidden'"></span>`;
}

function slots(names, total, isTurn) {
  let h = '';
  for (let i = 0; i < total; i++) {
    const n = names[i], cur = isTurn && i === names.length;
    h += `<li class="list-group-item d-flex align-items-center gap-2 ${cur ? 'active' : ''}">` + (n
      ? `${pic(n, 's1')}<div><div class="fw-semibold">${esc(n)}</div>
         <div class="small ${cur ? '' : 'text-secondary'}">${heroMap[n] ? heroMap[n].role : ''}</div></div>`
      : `<div class="slot-empty"></div><span>${cur ? 'Giliran pick…' : '—'}</span>`) + `</li>`;
  }
  return h;
}

function render() {
  const s = state;
  $('me').innerHTML = slots(s.me, 5, s.turn === 'ME');
  $('en').innerHTML = slots(s.enemy, 5, s.turn === 'EN');
  $('pm').textContent = s.win_probability.toFixed(1);
  $('pe').textContent = (100 - s.win_probability).toFixed(1);
  $('bar').style.width = s.win_probability + '%';
  $('bar2').style.width = (100 - s.win_probability) + '%';
  $('status').textContent = s.done ? 'Draft selesai. Ini estimasi akhir peluang menang tim kamu.'
    : (s.turn === 'ME' ? `Giliran kamu: pilih ${s.picks_this_turn} hero` : `Giliran musuh: masukkan ${s.picks_this_turn} hero`)
      + ` (pick ${s.pick_number} dari 10)`;

  $('sugCard').style.display = s.turn === 'ME' ? 'block' : 'none';
  $('open').textContent = 'Lane belum terisi: ' + (s.open_lanes.join(', ') || 'semua terisi');
  $('sug').innerHTML = s.suggestions.map(x => `
    <button class="list-group-item list-group-item-action d-flex gap-2 align-items-center" data-p="${esc(x.hero)}">
      ${pic(x.hero, 's3')}
      <div><b>${esc(x.hero)}</b> <span class="text-secondary small">${x.role} · estimasi menang ${x.score}%</span><br>
      <span class="small text-secondary">
        ${x.fills_lanes.length ? 'Mengisi ' + x.fills_lanes.join('/') + '. ' : ''}
        ${x.strong_against.length ? 'Unggul vs ' + x.strong_against.join(', ') + '. ' : ''}
        ${x.weak_against.length ? 'Rawan vs ' + x.weak_against.join(', ') + '.' : ''}
      </span></div></button>`).join('');

  const q = $('q').value.toLowerCase();
  $('grid').innerHTML = heroes.filter(h => h.name.toLowerCase().includes(q)).map(h => `
    <div class="col"><button class="btn btn-outline-secondary w-100 hero-btn" data-p="${esc(h.name)}" title="${esc(h.name)} (${h.role})"
      ${picks.includes(h.name) || s.done ? 'disabled' : ''}>${pic(h.name, 's2')}<span><span class="nm">${esc(h.name)}</span><span class="rl">${h.role}</span></span></button></div>`).join('');
  renderTeamBuild();
}

/* ===================== TAB BUILD ITEM ===================== */
const TAB_LIST = ['Attack', 'Magic', 'Defense', 'Movement', 'Jungle', 'Roam'];
let items = [], itemMap = {}, bHero = null, bState = {}, curSlot = null, curTab = 'Attack', selItem = null;
const eqModal = new bootstrap.Modal($('eqModal'));

async function loadItems() {
  try {
    items = await (await fetch('/draft/items')).json();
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
    const res = await fetch('/draft/builds?hero=' + encodeURIComponent(bHero));
    const list = await res.json();
    if (!Array.isArray(list) || !list.length) { $('bMsg').textContent = 'Belum ada build rekomendasi untuk hero ini di database.'; return; }
    const st = stateOf(bHero), ids = list[0].items.filter(id => itemMap[id]).slice(0, 6);
    st.main = Array(6).fill(null); ids.forEach((id, n) => st.main[n] = id);
    $('bMsg').textContent = 'Memakai: ' + list[0].name;
    renderBuilder();
  } catch (e) { $('bMsg').textContent = 'Gagal memuat build rekomendasi.'; }
}

document.addEventListener('click', e => {
  const t = e.target;
  // --- tab Build Item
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
  // --- tab Draft Pick
  const b = t.closest('button'); if (!b) return;
  if (b.dataset.p && picks.length < 10 && !picks.includes(b.dataset.p)) picks.push(b.dataset.p);
  else if (b.id === 'undo') picks.pop();
  else if (b.id === 'reset') { picks = []; bState = {}; bHero = null; }
  else if (b.id === 'first' || b.id === 'second') {
    first = b.id === 'first'; picks = []; bState = {}; bHero = null;
    $('first').className = 'btn ' + (first ? 'btn-primary' : 'btn-outline-primary');
    $('second').className = 'btn ' + (first ? 'btn-outline-primary' : 'btn-primary');
  } else return;
  refresh();
});
document.addEventListener('dblclick', e => { if (e.target.closest('[data-item]')) equip(); });
$('eqBasic').addEventListener('change', renderPicker);
$('q').addEventListener('input', () => state && render());
load();

// alamat lama ensiklopedia (/draft#ensiklopedia atau #hero-<id>) diarahkan ke halaman barunya
if (/^#(ensiklopedia|hero-\d+)$/.test(location.hash)) location.replace(BASE + 'heroes' + location.hash);
</script>
</body>
</html>
