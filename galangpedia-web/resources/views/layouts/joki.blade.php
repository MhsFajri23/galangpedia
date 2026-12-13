<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Joki Rank') · MolePedia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/joki.css') }}?v={{ filemtime(public_path('css/joki.css')) }}">
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body class="jk">
<header class="jk-top">
  <a class="jk-brand" href="{{ route('home') }}">Mole<span>Pedia</span></a>
  <nav class="jk-nav" aria-label="Navigasi joki">
  <a class="jk-pill" href="{{ route('home') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Beranda</a>
  @auth
    <a class="jk-pill" href="{{ route('joki.orders') }}">Pesanan saya</a>
    @if (auth()->user()->isAdmin())<a class="jk-pill jk-pill-sun" href="{{ route('admin.joki.index') }}">Kelola joki</a>@endif
    <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf
      <button class="jk-pill jk-pill-out">Keluar ({{ auth()->user()->username }})</button></form>
  @else
    <a class="jk-pill jk-pill-main" href="{{ route('login') }}">Masuk</a>
  @endauth
  </nav>
</header>

<main class="jk-wrap">
  @if (session('status'))<div class="jk-alert ok">{{ session('status') }}</div>@endif
  @if (session('error'))<div class="jk-alert bad">{{ session('error') }}</div>@endif

  @yield('content')
</main>
@stack('scripts')
</body>
</html>