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
  <link rel="stylesheet" href="{{ asset('css/winrate.css') }}?v={{ filemtime(public_path('css/winrate.css')) }}">
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body class="wr-page">
<nav class="wr-nav">
  <div class="in">
    <a class="wr-logo" href="{{ route('home') }}">Mole<span>Pedia</span></a>
    <a class="wr-pill pill-back" href="{{ route('home') }}" aria-label="Beranda"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg><span class="lbl">Beranda</span></a>
    <div class="right">
      @auth
        <span class="wr-who">{{ auth()->user()->username }}
          @if (auth()->user()->role !== 'user')<span class="wr-badge">{{ auth()->user()->role }}</span>@endif
        </span>
        <form method="POST" action="{{ route('logout') }}" class="m-0" style="margin:0">
          @csrf
          <button class="wr-pill">Keluar</button>
        </form>
      @else
        <a class="wr-pill" href="{{ route('login') }}">Masuk</a>
        <a class="wr-pill wr-pill-sun" href="{{ route('register') }}">Daftar</a>
      @endauth
    </div>
  </div>
</nav>

<main class="wr-wrap">
  @if (session('status'))
    <div class="wr-alert ok">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="wr-alert bad">
      <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  @yield('content')
</main>

<script>
  // helper fetch JSON dengan CSRF, dipakai halaman-halaman fitur
  window.api = async function (url, method = 'GET', body = null) {
    const res = await fetch(url, {
      method,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: body ? JSON.stringify(body) : null
    });
    let data = null;
    try { data = await res.json(); } catch (e) {}
    if (!res.ok) {
      const msg = (data && (data.message || Object.values(data.errors || {}).flat()[0])) || ('Terjadi kesalahan (' + res.status + ')');
      throw new Error(msg);
    }
    return data;
  };
</script>
@stack('scripts')
</body>
</html>