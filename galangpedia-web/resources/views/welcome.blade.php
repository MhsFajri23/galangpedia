<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MLBBpedia — Kenali hero, kuasai arena</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

{{-- ===================== NAVBAR ===================== --}}
<header class="nav">
  <div class="wrap">
    <a href="/" class="logo">MLBB<span>pedia</span></a>

    <nav class="nav-links">
      <a href="/" class="active">Beranda</a>
      {{-- GANTI href "#" dengan route fiturmu --}}
      <!-- <a href="#">Analisis Draft</a>
      <a href="#">Hero</a> -->
    </nav>

    <div class="nav-right">
      @auth
        <span class="who">{{ auth()->user()->username ?? auth()->user()->name }}</span>
        <a href="{{ route('profile.edit') }}" class="btn-link">Profil</a>
        @if (auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="btn-link">Admin</a>
        @endif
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

<main class="wrap">

  {{-- ===================== CAROUSEL ===================== --}}
  {{-- Ganti background-image tiap slide dengan banner buatanmu (taruh di public/img/banner/) --}}
  <section class="carousel" id="carousel">
    <div class="slide active" style="background-image:url('{{ asset('img/heroes/aamonwpp.jpeg') }}'),linear-gradient(135deg,#10224a,#070b14)">
      <div class="tag">Your strategy starts here</div>
      <h2>Kenali hero.<br>Kuasai arena.</h2>
      <p>Jelajahi hero, racik build item, dan susun komposisi tim terbaikmu bersama MLBBpedia.</p>
      <a href="{{ route('register') }}" class="btn-fill">Mulai sekarang</a>
    </div>

    <div class="slide" style="background-image:linear-gradient(135deg,#12306b,#070b14)">
      <div class="tag">Simulasi Draft</div>
      <h2>Latihan draft<br>sebelum ranked.</h2>
      <p>Coba pick dan ban dalam simulasi, lalu lihat kekuatan dan kelemahan komposisimu.</p>
      <a href="{{ url('/draft') }}" class="btn-fill">Coba simulasi</a>
    </div>

    <div class="slide" style="background-image:linear-gradient(135deg,#1a2a5e,#0a1224)">
      <div class="tag">Build Item</div>
      <h2>Racik build<br>untuk tiap situasi.</h2>
      <p>Simpan kombinasi item andalanmu dan bandingkan efeknya untuk setiap hero.</p>
      <a href="{{ route('builds.index') }}" class="btn-fill">Lihat build</a>
    </div>

    <button class="arrow prev" aria-label="Sebelumnya">&#8249;</button>
    <button class="arrow next" aria-label="Berikutnya">&#8250;</button>
    <div class="dots"></div>
  </section>

  {{-- ===================== CARD FITUR ===================== --}}
  <div class="section-head">
    <h3>Mulai dari sini</h3>
    <p>Pilih fitur yang kamu butuhkan untuk menyusun strategi.</p>
  </div>

  <section class="grid">
    {{-- GANTI href="#" dengan route tiap fitur, dan img dengan gambar yang kamu mau --}}
    <a href="{{ url('/draft') }}" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/alucard.png') }}" alt=""></div>
      <div class="bar"><b>Simulasi Draft</b><small>Pick &amp; Ban</small></div>
    </a>

    <a href="{{ route('winrate.index') }}" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/aldous.png') }}" alt=""></div>
      <div class="bar"><b>Kalkulator Winrate</b><small></small></div>
    </a>

    <a href="{{ route('heroes.index') }}" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/aamon.png') }}" alt=""></div>
      <div class="bar"><b>Daftar Hero</b><small>Semua hero</small></div>
    </a>

    <a href="#" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/akai.png') }}" alt=""></div>
      <div class="bar"><b>Daftar Item</b><small>Semua item</small></div>
    </a>

    <a href="{{ route('joki.index') }}" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/angela.png') }}" alt=""></div>
      <div class="bar"><b>Order Joki</b><small></small></div>
    </a>

    <a href="{{ route('favorites.index') }}" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/alice.png') }}" alt=""></div>
      <div class="bar"><b>Hero Favorit</b><small>Tandai hero</small></div>
    </a>

    <a href="{{ route('builds.index') }}" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/alpha.png') }}" alt=""></div>
      <div class="bar"><b>Leaderboard Build</b><small>Build terbaik</small></div>
    </a>

    <a href="{{ route('leaderboard.index') }}" class="card">
      <div class="thumb"><img src="{{ asset('img/heroes/argus.png') }}" alt=""></div>
      <div class="bar"><b>Leaderboard Pemain</b><small>Peringkat</small></div>
    </a>
  </section>

</main>

<footer>&copy; {{ date('Y') }} MLBBpedia</footer>

<script>
  (function(){
    var root = document.getElementById('carousel');
    var slides = root.querySelectorAll('.slide');
    var dotsBox = root.querySelector('.dots');
    var i = 0, timer;

    slides.forEach(function(_, n){
      var b = document.createElement('button');
      b.setAttribute('aria-label', 'Slide ' + (n+1));
      b.addEventListener('click', function(){ go(n); restart(); });
      dotsBox.appendChild(b);
    });
    var dots = dotsBox.querySelectorAll('button');

    function go(n){
      slides[i].classList.remove('active'); dots[i].classList.remove('active');
      i = (n + slides.length) % slides.length;
      slides[i].classList.add('active'); dots[i].classList.add('active');
    }
    function restart(){ clearInterval(timer); timer = setInterval(function(){ go(i+1); }, 5000); }

    root.querySelector('.prev').addEventListener('click', function(){ go(i-1); restart(); });
    root.querySelector('.next').addEventListener('click', function(){ go(i+1); restart(); });
    dots[0].classList.add('active');
    restart();
  })();
</script>
</body>
</html>