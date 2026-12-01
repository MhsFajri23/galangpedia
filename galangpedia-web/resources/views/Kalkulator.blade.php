<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kalkulator Win Rate — MLBBpedia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/Kalkulator.css') }}">
</head>
<body class="calc-page">

{{-- ===================== NAVBAR (sama dengan beranda) ===================== --}}
<header class="nav">
  <div class="wrap">
    <a href="/" class="logo">MLBB<span>pedia</span></a>

    <nav class="nav-links">
      <a href="/">Beranda</a>
      <a href="{{ url('/draft') }}">Analisis Draft</a>
      <a href="{{ url('/draft#ensiklopedia') }}">Hero</a>
      <a href="{{ route('kalkulator') }}" class="active">Kalkulator</a>
    </nav>

    <div class="nav-right">
      @auth
        <span class="who">{{ auth()->user()->username ?? auth()->user()->name }}</span>
        @if (Route::has('logout'))
          <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="btn-link">Keluar</button>
          </form>
        @endif
      @else
        <a href="{{ route('login') }}" class="btn-link">Masuk</a>
        <a href="{{ route('register') }}" class="btn-fill">Daftar</a>
      @endauth
    </div>
  </div>
</header>

{{-- ===================== KALKULATOR ===================== --}}
<main class="wrap">
  <section class="calc">
    <h1>Kalkulator Win Rate</h1>
    <p class="lead">Digunakan untuk menghitung total jumlah pertandingan yang harus diambil untuk mencapai target tingkat kemenangan yang diinginkan.</p>

    <form id="calcForm" novalidate>
      <div class="row">
        <label for="total">Total Pertandingan Kamu Saat Ini</label>
        <input type="number" id="total" inputmode="numeric" min="1" step="1" placeholder="Contoh: 223">
      </div>

      <div class="row">
        <label for="wr">Total Win Rate Kamu Saat Ini (%)</label>
        <input type="number" id="wr" inputmode="decimal" min="0" max="100" step="any" placeholder="Contoh: 54">
      </div>

      <div class="row">
        <label for="target">Win Rate Total yang Kamu Inginkan (%)</label>
        <input type="number" id="target" inputmode="decimal" min="0" max="100" step="any" placeholder="Contoh: 70">
      </div>

      <div class="actions">
        <button type="submit" class="btn-main">Hitung</button>
        {{-- GANTI href "#" dengan halaman Order Joki kalau sudah ada, mis. {{ url('/joki') }} --}}
        <a href="#" class="btn-alt">Pesan Joki</a>
      </div>
    </form>

    <div id="result" class="result" aria-live="polite"></div>
  </section>
</main>

<footer>&copy; {{ date('Y') }} MLBBpedia</footer>

<script>
  (function(){
    var form = document.getElementById('calcForm');
    var box  = document.getElementById('result');
    var fmt  = function(n){ return n.toLocaleString('id-ID'); };

    function show(html, isError){
      box.className = 'result show' + (isError ? ' error' : '');
      box.innerHTML = html;
    }

    form.addEventListener('submit', function(e){
      e.preventDefault();

      var n = parseInt(document.getElementById('total').value, 10);
      var w = parseFloat(document.getElementById('wr').value);
      var t = parseFloat(document.getElementById('target').value);

      if (isNaN(n) || isNaN(w) || isNaN(t)) {
        return show('Isi ketiga kolom dengan angka terlebih dahulu.', true);
      }
      if (n < 1)            return show('Total pertandingan minimal 1.', true);
      if (w < 0 || w > 100) return show('Win rate saat ini harus antara 0 dan 100.', true);
      if (t < 0 || t > 100) return show('Win rate target harus antara 0 dan 100.', true);

      if (w >= t) {
        return show('<div class="big">Sudah tercapai</div><p class="note">Win rate kamu saat ini (' + w + '%) sudah sama dengan atau lebih tinggi dari target (' + t + '%).</p>', false);
      }
      if (t >= 100) {
        return show('Target 100% tidak bisa dicapai kalau kamu sudah pernah kalah, karena butuh pertandingan menang tanpa batas.', true);
      }

      // (menang + x) / (total + x) = t/100  ->  x = total * (t - w) / (100 - t)
      var x = Math.ceil(n * (t - w) / (100 - t) - 1e-9);
      var menang = n * w / 100;
      var akhir  = (menang + x) / (n + x) * 100;

      show(
        '<div class="big">' + fmt(x) + '<small>kali menang beruntun</small></div>' +
        '<dl>' +
          '<div><dt>Total pertandingan menjadi</dt><dd>' + fmt(n + x) + '</dd></div>' +
          '<div><dt>Perkiraan jumlah menang saat ini</dt><dd>' + fmt(Math.round(menang)) + '</dd></div>' +
          '<div><dt>Win rate setelah itu</dt><dd>' + akhir.toFixed(2).replace('.', ',') + '%</dd></div>' +
        '</dl>' +
        '<p class="note">Perhitungan mengasumsikan semua pertandingan berikutnya dimenangkan tanpa kalah.</p>',
        false
      );
    });
  })();
</script>
</body>
</html>