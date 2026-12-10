@extends('layouts.winrate')
@section('title', 'Kalkulator win rate — MLBBpedia')

@section('content')
{{-- HERO: judul + foto --}}
<section class="wr-card wr-hero">
  <div class="txt">
    <span class="wr-tag">Alat bantu</span>
    <h1>Kalkulator win rate hero</h1>
    <p>Hitung berapa kemenangan beruntun yang dibutuhkan, lalu simpan sebagai catatan untuk melihat perkembanganmu dari waktu ke waktu.</p>
  </div>
  <img src="{{ asset('img/daftar-hero/banner.jpg') }}" alt="Ilustrasi hero Mobile Legends" width="596" height="335">
</section>

<div class="wr-grid">

  {{-- KIRI: form kalkulator --}}
  <section class="wr-card">
    <div class="wr-body">
      <label for="hero">Hero</label>
      <select id="hero" class="wr-sel">
        @if (count($favIds))
          <optgroup label="Favoritku">
            @foreach ($heroes->whereIn('id', $favIds) as $h)
              <option value="{{ $h->id }}" @selected($selected === (int) $h->id)>{{ $h->name }}</option>
            @endforeach
          </optgroup>
          <optgroup label="Semua hero">
        @endif
        @foreach ($heroes as $h)
          <option value="{{ $h->id }}" @selected($selected === (int) $h->id)>{{ $h->name }}</option>
        @endforeach
        @if (count($favIds))</optgroup>@endif
      </select>

      <div class="wr-fields">
        <div>
          <label for="matches">Total match</label>
          <input type="number" id="matches" class="wr-in" min="1" max="100000" step="1" placeholder="mis. 120">
        </div>
        <div>
          <label for="rate">Win rate saat ini (%)</label>
          <input type="number" id="rate" class="wr-in" min="0" max="100" step="0.01" placeholder="mis. 54.5">
        </div>
        <div class="full">
          <label for="target">Target win rate (%)</label>
          <input type="number" id="target" class="wr-in" min="1" max="99.99" step="0.01" value="60">
        </div>
      </div>

      <div id="result">
        Isi total match dan win rate untuk melihat hasilnya.
      </div>

      <button class="wr-save" id="save" disabled>Simpan sebagai catatan</button>
      <div class="wr-hint">Setiap penyimpanan menambah satu titik pada grafik. Catatan lama tidak ditimpa.</div>
      <div id="msg"></div>
    </div>
  </section>

  {{-- KANAN: grafik + riwayat --}}
  <div class="wr-stack">
    <section class="wr-card">
      <div class="wr-head">Perkembangan win rate <span id="chartHero" class="sub"></span></div>
      <div class="wr-body">
        <div class="chart-box"><canvas id="chart" aria-label="Grafik garis win rate"></canvas></div>
        <div id="chartEmpty" class="text-center d-none">Belum ada catatan untuk hero ini. Simpan catatan pertamamu di sebelah kiri. Grafik muncul setelah ada catatan.</div>
      </div>
    </section>

    <section class="wr-card">
      <div class="wr-head">Riwayat catatan</div>
      <div class="wr-tablewrap">
        <table class="wr-table">
          <thead><tr><th>Waktu</th><th class="text-end">Match</th><th class="text-end">Menang</th><th class="text-end">Win rate</th><th class="text-end">Perubahan</th><th></th></tr></thead>
          <tbody id="rows"></tbody>
        </table>
      </div>
    </section>
  </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
  const $ = id => document.getElementById(id);
  const hero = $('hero'), matches = $('matches'), rate = $('rate'), target = $('target');
  const BASE = '{{ url('/winrate') }}';
  let chart = null, rows = [];

  Chart.defaults.color = getComputedStyle(document.body).color;
  Chart.defaults.borderColor = 'rgba(26,21,48,.18)';
  Chart.defaults.font.family = "'Public Sans', system-ui, sans-serif";
  Chart.defaults.font.weight = '700';

  /* ---------- kalkulator ---------- */
  function calc() {
    const m = parseInt(matches.value, 10), r = parseFloat(rate.value), t = parseFloat(target.value);
    const ok = m >= 1 && r >= 0 && r <= 100;
    $('save').disabled = !ok;
    if (!ok) { $('result').textContent = 'Isi total match dan win rate untuk melihat hasilnya.'; return; }

    const w = Math.round(m * r / 100), l = m - w, eff = w / m * 100;
    let html = '<div><b>' + w + '</b> menang, <b>' + l + '</b> kalah dari <b>' + m + '</b> match (win rate efektif ' + eff.toFixed(2) + '%).</div>';

    if (t > 0 && t < 100) {
      if (eff >= t) {
        html += '<div class="mt-2 text-success">Win rate sudah di atas target ' + t + '%.</div>';
        // berapa kekalahan beruntun yang masih aman sebelum turun di bawah target
        const safe = Math.floor(w / (t / 100) - m + 1e-9);
        if (safe >= 1) html += '<div>Kamu masih boleh kalah <b>' + safe + '</b>x berturut-turut sebelum turun di bawah target.</div>';
      } else {
        const x = Math.ceil((t / 100 * m - w) / (1 - t / 100) - 1e-9);
        html += '<div class="mt-2">Butuh <b>' + x + '</b> kemenangan beruntun untuk mencapai ' + t + '%.</div>';
      }
    } else if (t >= 100) {
      html += '<div class="mt-2 text-secondary">Target 100% tidak bisa dicapai kalau sudah pernah kalah.</div>';
    }
    $('result').innerHTML = html;
  }
  [matches, rate, target].forEach(el => el.addEventListener('input', calc));

  /* ---------- riwayat & grafik ---------- */
  function renderChart() {
    $('chartHero').textContent = '· ' + hero.options[hero.selectedIndex].text;
    const has = rows.length > 0;
    $('chart').parentElement.classList.toggle('d-none', !has);
    $('chartEmpty').classList.toggle('d-none', has);
    if (chart) { chart.destroy(); chart = null; }
    if (!has) return;

    const vals = rows.map(r => r.win_rate);
    chart = new Chart($('chart'), {
      type: 'line',
      data: {
        labels: rows.map(r => r.label),
        datasets: [{ label: 'Win rate (%)', data: vals, borderColor: '#1A1530', backgroundColor: 'rgba(255,216,74,.55)',
                     borderWidth: 3, fill: true, tension: .25, pointRadius: 6, pointHoverRadius: 8,
                     pointBackgroundColor: '#7C4DFF', pointBorderColor: '#1A1530', pointBorderWidth: 3 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        scales: { y: { min: Math.max(0, Math.floor(Math.min(...vals) - 5)), max: Math.min(100, Math.ceil(Math.max(...vals) + 5)),
                       ticks: { callback: v => v + '%' } } },
        plugins: { legend: { display: false },
                   tooltip: { backgroundColor: '#1A1530', titleColor: '#FFD84A', bodyColor: '#fff', padding: 12, cornerRadius: 10,
                     callbacks: {
                     title: items => rows[items[0].dataIndex].at,
                     label: c => 'Win rate: ' + c.parsed.y.toFixed(2) + '%',
                     afterLabel: c => rows[c.dataIndex].wins + ' menang dari ' + rows[c.dataIndex].matches + ' match' } } }
      }
    });
  }

  function renderRows() {
    const tb = $('rows');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="6" class="text-center text-secondary py-3">Belum ada catatan.</td></tr>'; return; }
    tb.innerHTML = rows.map((r, i) => {
      const d = i ? r.win_rate - rows[i - 1].win_rate : null;
      const dt = d === null ? '<span class="text-secondary">—</span>'
        : '<span class="' + (d > 0 ? 'text-success' : d < 0 ? 'text-danger' : 'text-secondary') + '">' + (d > 0 ? '▲ +' : d < 0 ? '▼ ' : '') + d.toFixed(2) + '</span>';
      return '<tr><td>' + r.at + '</td><td class="text-end">' + r.matches + '</td><td class="text-end">' + r.wins +
             '</td><td class="text-end">' + r.win_rate.toFixed(2) + '%</td><td class="text-end">' + dt +
             '</td><td class="text-end"><button class="btn btn-sm btn-link text-danger p-0" data-del="' + r.id + '">Hapus</button></td></tr>';
    }).reverse().join('');   // terbaru di atas
  }

  async function load(prefill) {
    try {
      rows = await api(BASE + '/' + hero.value + '/history');
    } catch (e) { rows = []; $('msg').innerHTML = '<span class="text-danger">' + e.message + '</span>'; }
    renderRows(); renderChart();
    if (prefill && rows.length) {            // isi kalkulator dengan catatan terakhir
      const last = rows[rows.length - 1];
      matches.value = last.matches; rate.value = last.win_rate;
    } else if (prefill) { matches.value = ''; rate.value = ''; }
    calc();
  }

  hero.addEventListener('change', () => {
    history.replaceState(null, '', BASE + '?hero=' + hero.value);
    $('msg').textContent = '';
    load(true);
  });

  $('save').addEventListener('click', async () => {
    const btn = $('save'); btn.disabled = true; $('msg').textContent = '';
    try {
      await api(BASE, 'POST', { hero_id: parseInt(hero.value, 10), matches: parseInt(matches.value, 10), win_rate: parseFloat(rate.value) });
      $('msg').innerHTML = '<span class="text-success">Catatan tersimpan.</span>';
      await load(false);
    } catch (e) { $('msg').innerHTML = '<span class="text-danger">' + e.message + '</span>'; }
    calc();
  });

  $('rows').addEventListener('click', async (e) => {
    const id = e.target.dataset.del;
    if (!id || !confirm('Hapus catatan ini?')) return;
    try { await api(BASE + '/' + id, 'DELETE'); await load(false); } catch (err) { alert(err.message); }
  });

  load(true);
})();
</script>
@endpush