@extends('layouts.app')
@section('title', 'Hero Encyclopedia — MolePedia')

@push('head')
  <link rel="stylesheet" href="{{ asset('css/encyclopedia-tab.css') }}?v={{ filemtime(public_path('css/encyclopedia-tab.css')) }}">
@endpush

@section('content')
<div class="enc" id="enc"><div class="empty">Memuat daftar hero…</div></div>
@endsection

@push('scripts')
<script>
const BASE = "{{ url('/') }}/";
const $ = id => document.getElementById(id);
const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');

/* ===================== TAB HERO ENCYCLOPEDIA ===================== */
(() => {
  const root = $('enc');
  const LANES = ['Roam', 'EXP Lane', 'Mid Lane', 'Gold Lane', 'Jungler'];
  const ROLES = ['Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support'];
  let ALL = [], mode = 'all', query = '', loading = null;
  const mk = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; };
  const getJSON = async url => { const r = await fetch(url); if (!r.ok) throw new Error(r.status); return r.json(); };

  // ---------- daftar hero: All / Lane / Role + pencarian ----------
  const bar = mk('div', 'tabs');
  [['all', 'All'], ['lane', 'Lane'], ['role', 'Role']].forEach(([m, t]) => {
    const b = mk('button', 'tab' + (m === mode ? ' on' : ''), t); b.type = 'button'; b.dataset.encMode = m; bar.append(b);
  });
  const search = mk('input', 'search'); search.type = 'search'; search.placeholder = 'Cari hero...'; search.autocomplete = 'off';
  bar.append(search);
  const box = mk('div');

  function tile(h) {
    const a = mk('a', 'tile'); a.href = '#hero-' + h.id; a.dataset.encOpen = h.id;
    const thumb = mk('div', 'thumb'), ph = mk('span', 'ph', h.name.charAt(0));
    const img = new Image(); img.loading = 'lazy'; img.alt = h.name; img.src = BASE + h.img;
    img.onerror = () => img.remove();          // gambar belum ada -> tampil huruf awal
    thumb.append(ph, img);
    a.append(thumb, mk('div', 'label', h.name));
    return a;
  }
  function section(title, list) {
    const g = mk('div', 'group'), grid = mk('div', 'grid');
    list.forEach(h => grid.append(tile(h)));
    g.append(mk('div', 'group-h', title + ' (' + list.length + ')'), grid);
    return g;
  }
  function groups(list) {
    if (mode === 'all') return [['All Heroes', list]];
    const keysOf = mode === 'lane' ? h => h.lanes : h => [h.role];
    const order = mode === 'lane' ? LANES : ROLES, map = {};
    list.forEach(h => keysOf(h).forEach(k => (map[k] = map[k] || []).push(h)));
    return order.filter(k => map[k]).concat(Object.keys(map).filter(k => !order.includes(k))).map(k => [k, map[k]]);
  }
  function renderList() {
    const list = ALL.filter(h => h.name.toLowerCase().includes(query));
    box.replaceChildren();
    if (!ALL.length) { box.append(mk('div', 'empty', 'Data hero kosong: pastikan service Python terhubung ke database (cek /health).')); return; }
    if (!list.length) { box.append(mk('div', 'empty', 'Hero tidak ditemukan.')); return; }
    groups(list).forEach(([t, l]) => box.append(section(t, l)));
  }
  function showList() {
    root.replaceChildren(bar, box); renderList();
    history.replaceState(null, '', '#ensiklopedia');
  }

  // ---------- detail hero: statistik + semua skill ----------
  function renderDetail(d) {
    const skills = d.forms.map(f => {
      const title = d.forms.length > 1 ? (f.name === 'Utama' ? 'Skill — Bentuk Utama' : 'Skill — ' + f.name) : 'Skill';
      return `<h2 class="sec-h">${esc(title)}</h2>` + f.skills.map(s => `
        <article class="skill">
          <div class="s-icon"><span class="ph">${esc(s.letter)}</span>${s.icon ? `<img src="${BASE}${esc(s.icon)}" alt="${esc(s.name)}" onerror="this.remove()">` : ''}</div>
          <div>
            <div class="s-top"><span class="s-name">${esc(s.name)}</span>
              <span class="slot ${s.slot === 'Ultimate' ? 'ult' : (s.slot === 'Passive' ? 'pas' : '')}">${esc(s.slot)}</span>
              <div class="meta">${s.cooldown ? `<span class="cd">Cooldown ${esc(s.cooldown)}</span>` : ''}${s.cost ? `<span class="mp">${esc(s.cost)}</span>` : ''}</div></div>
            <div class="s-desc">${esc(s.description).replace(/\n/g, '<br>')}</div>
          </div>
        </article>`).join('');
    }).join('') || '<h2 class="sec-h">Skill</h2><div class="notice">Data skill hero ini belum tersedia di database.</div>';
    const pg = (x, arrow) => x ? `<a href="#hero-${x.id}" data-enc-open="${x.id}">${arrow === 'l' ? '← ' + esc(x.name) : esc(x.name) + ' →'}</a>` : '<span></span>';
    root.innerHTML = `
      <div class="crumb"><a href="#ensiklopedia" data-enc-list>Hero</a> / ${esc(d.name)}</div>
      <section class="hero-card">
        <div class="portrait"><span class="ph">${esc(d.name.charAt(0))}</span>${d.image ? `<img src="${BASE}${esc(d.image)}" alt="${esc(d.name)}" onerror="this.remove()">` : ''}</div>
        <div>
          <h1 class="hero-name">${esc(d.name)}</h1>
          <div class="chips"><span class="chip role">${esc(d.role)}</span>${d.lanes.map(l => `<span class="chip lane">${esc(l)}</span>`).join('')}</div>
          ${d.specialties.length ? `<div class="label-sm">Specialty</div><div class="chips">${d.specialties.map(x => `<span class="chip">${esc(x)}</span>`).join('')}</div>` : ''}
          <div class="stats">
            <div class="stat hp"><b>${esc(d.hp)}</b><small>HP dasar</small></div>
            <div class="stat mana"><b>${esc(d.mana)}</b><small>Mana dasar</small></div>
            <div class="stat ms"><b>${esc(d.ms)}</b><small>Movement speed</small></div>
          </div>
        </div>
      </section>
      ${skills}
      <nav class="pager">${pg(d.prev, 'l')}<a class="mid" href="#ensiklopedia" data-enc-list>Semua hero</a>${pg(d.next, 'r')}</nav>`;
  }
  async function openHero(id) {
    root.replaceChildren(mk('div', 'empty', 'Memuat…'));
    try {
      renderDetail(await getJSON('/draft/encyclopedia/' + id));
      history.replaceState(null, '', '#hero-' + id);
      if (root.scrollIntoView) root.scrollIntoView({block: 'start'});
    } catch (e) { root.replaceChildren(mk('div', 'notice', 'Gagal memuat data hero. Pastikan service Python berjalan.')); }
  }

  // ---------- event ----------
  root.addEventListener('click', e => {
    const m = e.target.closest('[data-enc-mode]');
    if (m) {
      mode = m.dataset.encMode;
      bar.querySelectorAll('.tab').forEach(t => t.classList.toggle('on', t.dataset.encMode === mode));
      renderList(); return;
    }
    const o = e.target.closest('[data-enc-open]');
    if (o) { e.preventDefault(); openHero(o.dataset.encOpen); return; }
    if (e.target.closest('[data-enc-list]')) { e.preventDefault(); showList(); }
  });
  search.addEventListener('input', () => { query = search.value.trim().toLowerCase(); renderList(); });

  // daftar dimuat saat halaman dibuka (jika URL berisi #hero-<id>, langsung tampilkan detail hero itu)
  function ensureLoaded() {
    if (!loading) loading = (async () => {
      try { ALL = await getJSON('/draft/encyclopedia'); } catch (e) { ALL = []; }
      const m = location.hash.match(/^#hero-(\d+)$/);
      if (m) openHero(m[1]); else showList();
    })();
    return loading;
  }
  ensureLoaded();
})();
</script>
@endpush