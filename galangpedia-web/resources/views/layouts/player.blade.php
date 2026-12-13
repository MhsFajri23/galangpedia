<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'MolePedia')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/player.css') }}?v={{ filemtime(public_path('css/player.css')) }}">
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body class="pl">
<nav class="pl-nav" aria-label="Navigasi utama">
  <div class="in">
    <a class="pl-logo" href="{{ route('home') }}">Mole<span>Pedia</span></a>
    <div class="pl-links">
      <a class="pl-link" href="{{ route('home') }}">Beranda</a>
      <a class="pl-link {{ request()->routeIs('leaderboard.*') ? 'on' : '' }}" href="{{ route('leaderboard.index') }}" @if (request()->routeIs('leaderboard.*')) aria-current="page" @endif>Leaderboard</a>
      <a class="pl-link {{ request()->routeIs('builds.*') ? 'on' : '' }}" href="{{ route('builds.index') }}" @if (request()->routeIs('builds.*')) aria-current="page" @endif>Build</a>
      @auth
        <a class="pl-link" href="{{ route('winrate.index') }}">Win rate</a>
        <a class="pl-link" href="{{ route('favorites.index') }}">Favorit</a>
      @endauth
    </div>
    <div class="pl-right">
      @auth
        @php $isProfile = request()->routeIs('players.*', 'profile.*', 'password.*'); @endphp
        <a class="btn-n btn-sm {{ $isProfile ? 'btn-grape' : 'btn-mint' }}" href="{{ route('players.show', auth()->id()) }}">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="uname">{{ auth()->user()->username }}</span>
          @if (auth()->user()->role !== 'user')<span class="chip" style="--c:var(--sun);color:var(--ink)">{{ auth()->user()->role }}</span>@endif
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
          @csrf
          <button class="btn-n btn-sm">Keluar</button>
        </form>
      @else
        <a class="btn-n btn-sm" href="{{ route('login') }}">Masuk</a>
        <a class="btn-n btn-sm btn-sun" href="{{ route('register') }}">Daftar</a>
      @endauth
    </div>
  </div>
</nav>

<main class="pl-wrap">
  @if (session('status'))
    <div class="pl-alert ok" role="status"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{{ session('status') }}</div>
  @endif
  @if (session('error'))
    <div class="pl-alert bad" role="alert"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>{{ session('error') }}</div>
  @endif
  @if ($errors->any())
    <div class="pl-alert bad" role="alert">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
      <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  @yield('content')
</main>
@stack('scripts')
</body>
</html>