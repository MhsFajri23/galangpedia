<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin') · Galangpedia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body class="adm">
@php
  $me = auth()->user();
  $isDash = request()->routeIs('admin.dashboard');
  $isJoki = request()->routeIs('admin.joki.*');
  $isHero = request()->routeIs('admin.heroes.*');
  $isItem = request()->routeIs('admin.items.*');
@endphp

<header class="a-top">
  <button type="button" class="a-burger" aria-label="Buka menu" aria-expanded="false" aria-controls="a-side" onclick="toggleSide()">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
  </button>
  <a class="a-logo" href="{{ route('admin.dashboard') }}">Mole<span>Pedia</span><em>admin</em></a>
  <div class="a-crumb">Panel admin / <b>@yield('crumb', 'Dashboard')</b></div>
  <div class="a-user">
    <div class="a-who"><strong>{{ $me->username }}</strong><small>{{ ucfirst($me->role) }}</small></div>
    <span class="a-avatar" aria-hidden="true">{{ strtoupper(mb_substr($me->username, 0, 1)) }}</span>
  </div>
</header>

<aside class="a-side" id="a-side">
  <h6>Kelola</h6>
  <a href="{{ route('admin.dashboard') }}" class="{{ $isDash ? 'on' : '' }}" @if($isDash) aria-current="page" @endif>
    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
    <span>Dashboard</span>
  </a>
  <a href="{{ route('admin.dashboard') }}#pengguna">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    <span>Pengguna</span>
  </a>
  <a href="{{ route('admin.dashboard') }}#build">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14.7 6.3 3 3M4 20l4.5-1 10.3-10.3a2.1 2.1 0 0 0-3-3L5.5 16 4 20z"/></svg>
    <span>Moderasi build</span>
  </a>
  <a href="{{ route('admin.heroes.index') }}" class="{{ $isHero ? 'on' : '' }}" @if($isHero) aria-current="page" @endif>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 17.5 3 6V3h3l11.5 11.5M13 19l6-6M16 16l4 4M19 21l2-2"/></svg>
    <span>Kelola hero</span>
  </a>
  <a href="{{ route('admin.items.index') }}" class="{{ $isItem ? 'on' : '' }}" @if($isItem) aria-current="page" @endif>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21 8-9-5-9 5v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>
    <span>Kelola item</span>
  </a>
  <a href="{{ route('admin.joki.index') }}" class="{{ $isJoki ? 'on' : '' }}" @if($isJoki) aria-current="page" @endif>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4zM17 5h3v2a3 3 0 0 1-3 3M7 5H4v2a3 3 0 0 0 3 3"/></svg>
    <span>Pesanan joki</span><small>ML</small>
  </a>

  <h6>Situs</h6>
  <a href="{{ route('home') }}">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
    <span>Beranda</span>
  </a>
  <a href="{{ route('builds.index') }}">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21V11M16 21V7M12 21V3M4 21h16"/></svg>
    <span>Leaderboard build</span>
  </a>
  <a href="{{ route('joki.index') }}">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
    <span>Halaman joki</span>
  </a>

  <form method="POST" action="{{ route('logout') }}" class="a-out">
    @csrf
    <button class="btn-n">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      Keluar
    </button>
  </form>
</aside>
<div class="a-scrim" onclick="toggleSide(false)"></div>

<main class="a-main">
  <div class="a-wrap">
    <div class="a-notice" id="a-notice" hidden>
      <p>Mode admin aktif. Perubahan hero &amp; item langsung dipakai simulasi draft dan ensiklopedia.</p>
      <button type="button" aria-label="Tutup pengumuman" onclick="closeNotice()">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    @if (session('status'))
      <div class="a-alert ok" role="status">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{{ session('status') }}
      </div>
    @endif
    @if (session('warning'))
      <div class="a-alert warn" role="alert">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg>{{ session('warning') }}
      </div>
    @endif
    @if (session('error'))
      <div class="a-alert bad" role="alert">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>{{ session('error') }}
      </div>
    @endif
    @if ($errors->any())
      <div class="a-alert bad" role="alert">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    @yield('content')
  </div>
</main>

<script>
  function toggleSide(force) {
    const open = document.body.classList.toggle('side-open', force);
    document.querySelector('.a-burger').setAttribute('aria-expanded', open);
  }
  function closeNotice() {
    document.getElementById('a-notice').hidden = true;
    try { localStorage.setItem('adminNoticeClosed', '1'); } catch (e) {}
  }
  try { if (!localStorage.getItem('adminNoticeClosed')) document.getElementById('a-notice').hidden = false; }
  catch (e) { document.getElementById('a-notice').hidden = false; }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') toggleSide(false); });
</script>
@stack('scripts')
</body>
</html>
