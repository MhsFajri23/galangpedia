<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Daftar Hero — MolePedia</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/daftar-hero.css') }}?v={{ filemtime(public_path('css/daftar-hero.css')) }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body class="dh">

<!-- ============ TOPBAR ============ -->
<header class="top">
  <a href="{{ route('home') }}" class="btn" aria-label="Beranda">←<span class="lbl"> Beranda</span></a>
  <a href="{{ route('home') }}" class="logo">Mole<span>Pedia</span></a>
  <span class="grow"></span>
  @auth
    @php $nama = auth()->user()->username ?? auth()->user()->name; @endphp
    <a href="{{ route('profile.edit') }}" class="profile"><span class="avatar">{{ strtoupper(mb_substr($nama, 0, 1)) }}</span><span>{{ $nama }}</span></a>
  @else
    <div class="auth">
      <a href="{{ route('login') }}" class="btn">Masuk</a>
      <a href="{{ route('register') }}" class="btn fill">Daftar</a>
    </div>
  @endauth
</header>

<main class="page">

  <!-- ============ DAFTAR HERO (All / Lane / Role) ============ -->
  <div id="dh-list">
    <div class="ph">
      <h1>Daftar hero</h1>
      <p class="mut">Jelajahi semua hero dan temukan yang cocok dengan gayamu.</p>
    </div>

    <div class="tabs" role="tablist">
      <button class="tab on" data-view="all" type="button">All</button>
      <button class="tab" data-view="lane" type="button">Lane</button>
      <button class="tab" data-view="role" type="button">Role</button>
    </div>

    <section class="v" id="v-all">
      <div class="bx ban">
        <div class="tx">
          <h2>Semua hero, satu tempat</h2>
          <p class="mut">Cari lewat nama atau huruf awal, lalu buka detail hero dan skill-nya.</p>
          <div class="pills" id="pl"></div>
        </div>
        <img src="{{ asset('img/daftar-hero/banner.jpg') }}" alt="">
      </div>
      <div class="mq"><div class="mt" id="mt"></div></div>
      <div class="flt">
        <label class="sr"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input id="q" type="search" placeholder="Cari nama hero" autocomplete="off"></label>
        <select id="so" aria-label="Urutan"><option value="az">Urut A–Z</option><option value="za">Urut Z–A</option></select>
        <span class="mut" id="cnt"></span>
      </div>
      <div class="lts" id="lt"></div>
      <div class="g" id="ga"><div class="notice">Memuat daftar hero…</div></div>
    </section>

    <section class="v" id="v-lane" hidden></section>

    <section class="v" id="v-role" hidden>
      <div class="rts" id="rt"></div>
      <div class="bx rbn" id="rf"></div>
      <div class="g" id="rgd"></div>
    </section>
  </div>

  <!-- ============ DETAIL HERO ============ -->
  <div id="dh-detail" hidden></div>

</main>

<script>
  window.DH = {
    base:  @json(url('/') . '/'),
    img:   @json(asset('img/daftar-hero') . '/'),
    list:  @json(url('/draft/encyclopedia')),
    detail: @json(url('/draft/encyclopedia') . '/'),
    favUrl: @json(url('/favorites') . '/'),
    login: @json(route('login')),
    auth:  @json(auth()->check()),
    fav:   @json($favIds ?? []),
    csrf:  @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/daftar-hero.js') }}?v={{ filemtime(public_path('js/daftar-hero.js')) }}"></script>
@include('partials.chatbot')
</body>
</html>
