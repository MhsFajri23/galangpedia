/* Daftar Hero: tab All / Lane / Role + halaman detail hero.
   Data dari endpoint yang sudah ada: GET /draft/encyclopedia (daftar) dan GET /draft/encyclopedia/{id} (detail).
   Konfigurasi dikirim dari Blade lewat window.DH. */
(() => {
  const D = window.DH;
  const $ = s => document.querySelector(s);
  const esc = s => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  const IMG = n => D.img + n + '.jpg';

  const ICON = {
    shield: '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
    sword: '<path d="M14 4l6-1-1 6L9 19l-4-4zM5 15l-2 2 4 4 2-2"/>',
    dagger: '<path d="M4 20L17 7M15 5l4-2-2 4zM9 15l-4-1"/>',
    spark: '<path d="M12 3l2 5 5 2-5 2-2 5-2-5-5-2 5-2z"/>',
    aim: '<circle cx="12" cy="12" r="7"/><path d="M12 2v5M12 17v5M2 12h5M17 12h5"/>',
    heart: '<path d="M12 20s-8-5-8-11a4.5 4.5 0 018-2.5A4.5 4.5 0 0120 9c0 6-8 11-8 11z"/>',
  };
  const ic = n => `<svg viewBox="0 0 24 24">${ICON[n]}</svg>`;

  // Role: warna, ikon, gambar hiasan banner (posisi gambar diatur agar wajah terlihat)
  const ROLES = {
    Tank:     { c: '#8EEBC4', i: 'shield', img: 'robot',  pos: '50% 0%',  d: 'Garda depan yang menyerap damage dan membuka war.' },
    Fighter:  { c: '#FF8A5B', i: 'sword',  img: 'hands',  pos: '50% 6%',  d: 'Petarung tangguh: kuat menyerang, tahan banting.' },
    Assassin: { c: '#B79CFF', i: 'dagger', img: 'purple', pos: '50% 50%', d: 'Pembunuh lincah yang menghabisi target penting.' },
    Mage:     { c: '#FF9FCB', i: 'spark',  img: 'queen',  pos: '50% 50%', d: 'Pengguna sihir dengan burst dan crowd control.' },
    Marksman: { c: '#FFD84A', i: 'aim',    img: 'dragon', pos: '50% 50%', d: 'Penyerang jarak jauh, sumber damage utama di late game.' },
    Support:  { c: '#7FD4FF', i: 'heart',  img: 'fairy',  pos: '50% 8%',  d: 'Penjaga tim lewat heal, shield, dan vision.' },
  };
  // Lane: kunci = nama lane di database
  const LANES = {
    'Roam':      { n: 'Roam',   t: 'Roam',      c: '#8EEBC4', i: 'shield', img: 'robot',  pos: '50% 4%',  d: 'Lindungi tim dan buka jalan untuk war.' },
    'Jungler':   { n: 'Jungle', t: 'Jungle',    c: '#B79CFF', i: 'dagger', img: 'purple', pos: '50% 50%', d: 'Kuasai buff dan objektif di seluruh map.' },
    'Mid Lane':  { n: 'Mid',    t: 'Mid lane',  c: '#FF9FCB', i: 'spark',  img: 'queen',  pos: '50% 50%', d: 'Rotasi cepat dengan burst dari tengah.' },
    'Gold Lane': { n: 'Gold',   t: 'Gold lane', c: '#FFD84A', i: 'aim',    img: 'dragon', pos: '50% 50%', d: 'Farming aman dan jadi carry andalan.' },
    'EXP Lane':  { n: 'EXP',    t: 'EXP lane',  c: '#FF8A5B', i: 'sword',  img: 'hands',  pos: '50% 4%',  d: 'Duel satu lawan satu di lane sendirian.' },
  };
  const roleOf = r => ROLES[r] || { c: '#B79CFF', i: 'spark', img: 'purple', pos: '50% 50%', d: '' };
  const laneName = l => (LANES[l] ? LANES[l].n : l);

  let ALL = [], mode = 'all', q = '', letter = '', sort = 'az', curRole = 'Tank';
  const fav = new Set((D.fav || []).map(Number));
  const detailCache = new Map();

  /* ---------- kartu hero ---------- */
  const card = h => `
    <article class="hc" data-id="${h.id}" tabindex="0" role="link" aria-label="Lihat detail ${esc(h.name)}">
      <span class="rc" style="background:${roleOf(h.role).c}">${esc(h.role)}</span>
      <button class="fv${fav.has(h.id) ? ' on' : ''}" data-fav="${h.id}" type="button" aria-label="Favorit ${esc(h.name)}">♥</button>
      <div class="thumb"><span>${esc(h.name.charAt(0))}</span><img loading="lazy" src="${esc(D.base + h.img)}" alt="${esc(h.name)}" onerror="this.remove()"></div>
      <div class="nm"><b>${esc(h.name)}</b><small>${esc(h.lanes.map(laneName).join(' / '))}</small></div>
    </article>`;

  /* ---------- tab All ---------- */
  function renderAll() {
    const list = ALL.filter(h => h.name.toLowerCase().includes(q) && (!letter || h.name[0].toUpperCase() === letter))
      .sort((a, b) => sort === 'az' ? a.name.localeCompare(b.name) : b.name.localeCompare(a.name));
    $('#ga').innerHTML = list.map(card).join('') || '<div class="notice">Hero tidak ditemukan.</div>';
    $('#cnt').textContent = list.length + ' hero ditampilkan';
    const letters = [...new Set(ALL.map(h => h.name[0].toUpperCase()))].sort();
    $('#lt').innerHTML = ['', ...letters].map(l => `<button class="ch${l === letter ? ' on' : ''}" data-letter="${l}" type="button">${l || 'All'}</button>`).join('');
  }
  function renderBanner() {
    $('#pl').innerHTML = [[ALL.length + ' hero', '#FFD84A'], ['6 role', '#8EEBC4'], ['5 lane', '#FF9FCB']]
      .map(a => `<span class="pill" style="background:${a[1]}">${a[0]}</span>`).join('');
    const t = `Daftar hero ◆ ${ALL.length} hero ◆ 6 role ◆ 5 lane ◆ Kenali hero, kuasai arena ◆ `;
    $('#mt').textContent = t.repeat(5) + t.repeat(5);
  }

  /* ---------- tab Lane ---------- */
  function renderLane() {
    $('#v-lane').innerHTML = Object.entries(LANES).map(([key, L]) => {
      const a = ALL.filter(h => h.lanes.includes(key));
      return `<section class="ls"><div class="bx lb" style="background:${L.c}">
        <div class="lt"><span class="ib">${ic(L.i)}</span><div><h2>${L.t}</h2><p>${L.d}</p></div><span class="cn">${a.length} hero</span></div>
        <img src="${IMG(L.img)}" style="object-position:${L.pos}" alt=""></div>
        <div class="row">${a.map(card).join('')}</div></section>`;
    }).join('');
  }

  /* ---------- tab Role ---------- */
  function renderRole() {
    const a = ALL.filter(h => h.role === curRole), R = roleOf(curRole);
    $('#rt').innerHTML = Object.keys(ROLES).map(k => `
      <button class="rt${k === curRole ? ' on' : ''}" style="--c:${ROLES[k].c}" data-role="${k}" type="button">
        <span class="ib" style="background:${ROLES[k].c}">${ic(ROLES[k].i)}</span>
        <span><b>${k}</b><small>${ALL.filter(h => h.role === k).length} hero</small></span></button>`).join('');
    const rf = $('#rf');
    rf.style.setProperty('--c', R.c);
    rf.innerHTML = `<img src="${IMG(R.img)}" style="object-position:${R.pos}" alt="">
      <div class="fo"><span class="pill">${a.length} hero</span><h2>Daftar hero ${esc(curRole)}</h2><p style="font-weight:600">${R.d}</p></div>`;
    $('#rgd').innerHTML = a.map(card).join('') || '<div class="notice">Belum ada hero untuk role ini.</div>';
  }

  /* ---------- detail hero ---------- */
  function skillCard(s) {
    const slotCls = s.slot === 'Ultimate' ? ' ult' : (s.slot === 'Passive' ? ' pas' : '');
    return `<article class="bx sk">
      <div class="sk-i"><span>${esc(s.letter)}</span>${s.icon ? `<img src="${esc(D.base + s.icon)}" alt="${esc(s.name)}" onerror="this.remove()">` : ''}</div>
      <div><div class="skh"><h3>${esc(s.name)}</h3><span class="bd${slotCls}">${esc(s.slot)}</span>
        <span class="mt2">${s.cooldown ? `<span class="bd cd">Cooldown ${esc(s.cooldown)}</span>` : ''}${s.cost ? `<span class="bd mp">${esc(s.cost)}</span>` : ''}</span></div>
        <p>${esc(s.description).replace(/\n/g, '<br>')}</p></div></article>`;
  }
  function renderDetail(d) {
    const R = roleOf(d.role);
    const skills = (d.forms || []).map(f => {
      const title = d.forms.length > 1 ? (f.name === 'Utama' ? 'Skill — Bentuk Utama' : 'Skill — ' + f.name) : 'Skill';
      return `<div class="bx sh"><h2>${esc(title)}</h2></div>` + f.skills.map(skillCard).join('');
    }).join('') || '<div class="bx sh"><h2>Skill</h2></div><div class="notice">Data skill hero ini belum tersedia di database.</div>';
    const nav = (x, arrow) => x ? `<a class="btn" href="#hero-${x.id}">${arrow === 'l' ? '← ' + esc(x.name) : esc(x.name) + ' →'}</a>` : '<span></span>';
    $('#dh-detail').innerHTML = `
      <div class="bx lb dhb" style="background:${R.c}"><div class="lt"><div><p class="crumb">Daftar hero / ${esc(d.name)}</p><h2>Detail hero</h2></div></div>
        <img src="${IMG(R.img)}" style="object-position:${R.pos}" alt=""></div>
      <section class="bx dc">
        <div class="pt"><span>${esc(d.name.charAt(0))}</span>${d.image ? `<img src="${esc(D.base + d.image)}" alt="${esc(d.name)}" onerror="this.remove()">` : ''}</div>
        <div class="dn"><h1>${esc(d.name)}</h1>
          <div class="pl"><span class="pill" style="background:${R.c}">${esc(d.role)}</span>${(d.lanes || []).map(l => `<span class="pill">${esc(l)}</span>`).join('')}</div>
          ${(d.specialties || []).length ? `<div class="lab">Specialty</div><div class="pl">${d.specialties.map(x => `<span class="pill">${esc(x)}</span>`).join('')}</div>` : ''}
          <div class="sts">
            <div class="stt" style="background:#8EEBC4"><b>${esc(d.hp)}</b><small>HP dasar</small></div>
            <div class="stt" style="background:#7FD4FF"><b>${esc(d.mana)}</b><small>Mana dasar</small></div>
            <div class="stt" style="background:#FFD84A"><b>${esc(d.ms)}</b><small>Movement speed</small></div>
          </div></div></section>
      ${skills}
      <nav class="nv">${nav(d.prev, 'l')}<a class="mid" href="#ensiklopedia">Semua hero</a>${nav(d.next, 'r')}</nav>`;
  }

  /* ---------- routing (hash: #hero-<id> atau #ensiklopedia) ---------- */
  async function route() {
    const m = location.hash.match(/^#hero-(\d+)$/);
    $('#dh-list').hidden = !!m; $('#dh-detail').hidden = !m;
    window.scrollTo(0, 0);
    if (!m) return;
    const id = m[1];
    $('#dh-detail').innerHTML = '<div class="notice">Memuat…</div>';
    try {
      if (!detailCache.has(id)) {
        const r = await fetch(D.detail + id, { headers: { Accept: 'application/json' } });
        if (!r.ok) throw new Error(r.status);
        detailCache.set(id, await r.json());
      }
      if (location.hash === '#hero-' + id) renderDetail(detailCache.get(id));
    } catch (e) {
      $('#dh-detail').innerHTML = '<div class="notice">Gagal memuat data hero. Pastikan service Python berjalan. <a class="mid" href="#ensiklopedia"><b>← Semua hero</b></a></div>';
    }
  }

  /* ---------- favorit ---------- */
  async function toggleFav(id) {
    if (!D.auth) { location.href = D.login; return; }
    try {
      const r = await fetch(D.favUrl + id, { method: 'POST', headers: { 'X-CSRF-TOKEN': D.csrf, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      if (!r.ok) throw new Error(r.status);
      const j = await r.json();
      j.favorited ? fav.add(id) : fav.delete(id);
      document.querySelectorAll(`[data-fav="${id}"]`).forEach(b => b.classList.toggle('on', j.favorited));
    } catch (e) { /* gagal: biarkan tampilan seperti semula */ }
  }

  /* ---------- event ---------- */
  document.addEventListener('click', e => {
    const f = e.target.closest('[data-fav]');
    if (f) { e.stopPropagation(); toggleFav(Number(f.dataset.fav)); return; }
    const c = e.target.closest('.hc');
    if (c) { location.hash = 'hero-' + c.dataset.id; return; }
    const t = e.target.closest('.tab');
    if (t) {
      mode = t.dataset.view;
      document.querySelectorAll('.tab').forEach(x => x.classList.toggle('on', x === t));
      document.querySelectorAll('.v').forEach(s => s.hidden = s.id !== 'v-' + mode);
      return;
    }
    const l = e.target.closest('[data-letter]');
    if (l) { letter = l.dataset.letter; renderAll(); return; }
    const r = e.target.closest('[data-role]');
    if (r) { curRole = r.dataset.role; renderRole(); }
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Enter' && e.target.classList && e.target.classList.contains('hc')) location.hash = 'hero-' + e.target.dataset.id;
  });
  $('#q').addEventListener('input', e => { q = e.target.value.trim().toLowerCase(); renderAll(); });
  $('#so').addEventListener('change', e => { sort = e.target.value; renderAll(); });
  window.addEventListener('hashchange', route);

  /* ---------- mulai ---------- */
  (async () => {
    try {
      const r = await fetch(D.list, { headers: { Accept: 'application/json' } });
      if (!r.ok) throw new Error(r.status);
      ALL = (await r.json()).map(h => ({ ...h, id: Number(h.id), lanes: h.lanes || [] }));
    } catch (e) { ALL = []; }
    if (!ALL.length) {
      $('#ga').innerHTML = '<div class="notice">Data hero kosong: pastikan service Python terhubung ke database (cek /health).</div>';
      $('#cnt').textContent = '';
    } else {
      renderBanner(); renderAll(); renderLane(); renderRole();
    }
    route();
  })();
})();
