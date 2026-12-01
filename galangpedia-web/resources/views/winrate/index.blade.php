@extends('layouts.app')
@section('title', 'Kalkulator win rate — MLBBpedia')

@section('content')
<div class="mb-3">
  <h1 class="h4 mb-0">Kalkulator win rate hero</h1>
  <div class="text-secondary small">Hitung berapa kemenangan beruntun yang dibutuhkan, lalu simpan sebagai catatan untuk melihat perkembanganmu dari waktu ke waktu.</div>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card">
      <div class="card-body">
        <label class="form-label small" for="hero">Hero</label>
        <select id="hero" class="form-select mb-3">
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

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label small" for="matches">Total match</label>
            <input type="number" id="matches" class="form-control" min="1" max="100000" step="1" placeholder="mis. 120">
          </div>
          <div class="col-6">
            <label class="form-label small" for="rate">Win rate saat ini (%)</label>
            <input type="number" id="rate" class="form-control" min="0" max="100" step="0.01" placeholder="mis. 54.5">
          </div>
          <div class="col-12">
            <label class="form-label small" for="target">Target win rate (%)</label>
            <input type="number" id="target" class="form-control" min="1" max="99.99" step="0.01" value="60">
          </div>
        </div>

        <div id="result" class="border rounded p-3 mb-3 bg-body-tertiary small">
          Isi total match dan win rate untuk melihat hasilnya.
        </div>

        <button class="btn btn-primary w-100" id="save" disabled>Simpan sebagai catatan</button>
        <div class="form-text">Setiap penyimpanan menambah satu titik pada grafik. Catatan lama tidak ditimpa.</div>
        <div id="msg" class="small mt-2"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card mb-3">
      <div class="card-header fw-semibold">Perkembangan win rate <span id="chartHero" class="text-secondary fw-normal"></span></div>
      <div class="card-body">
        <div class="chart-box"><canvas id="chart" aria-label="Grafik garis win rate"></canvas></div>
        <div id="chartEmpty" class="text-center text-secondary py-5 d-none">Belum ada catatan untuk hero ini. Simpan catatan pertamamu di sebelah kiri. Grafik muncul setelah ada catatan.</div>
      </div>
    </div>

    <div class="card">
      <div class="card-header fw-semibold">Riwayat catatan</div>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead><tr><th>Waktu</th><th class="text-end">Match</th><th class="text-end">Menang</th><th class="text-end">Win rate</th><th class="text-end">Perubahan</th><th></th></tr></thead>
          <tbody id="rows"></tbody>
        </table>
      </div>
    </div>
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
  Chart.defaults.borderColor = 'rgba(128,128,128,.25)';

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
        datasets: [{ label: 'Win rate (%)', data: vals, borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.15)',
                     fill: true, tension: .25, pointRadius: 4, pointHoverRadius: 6 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        scales: { y: { min: Math.max(0, Math.floor(Math.min(...vals) - 5)), max: Math.min(100, Math.ceil(Math.max(...vals) + 5)),
                       ticks: { callback: v => v + '%' } } },
        plugins: { legend: { display: false },
                   tooltip: { callbacks: {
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
