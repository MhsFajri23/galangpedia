<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'MLBBpedia')</title>
  <script>document.documentElement.setAttribute('data-bs-theme', matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');</script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/community.css') }}">
  @stack('head')
</head>
<body class="bg-body-tertiary">
<nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top">
  <div class="container" style="max-width:1100px">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">MLBB<span class="text-primary">pedia</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/draft') }}">Analisis draft</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('favorites.*') ? 'active fw-semibold' : '' }}" href="{{ route('favorites.index') }}">Hero favorit</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('builds.*') ? 'active fw-semibold' : '' }}" href="{{ route('builds.index') }}">Leaderboard build</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('leaderboard.*') || request()->routeIs('players.*') ? 'active fw-semibold' : '' }}" href="{{ route('leaderboard.index') }}">Leaderboard pemain</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('winrate.*') ? 'active fw-semibold' : '' }}" href="{{ route('winrate.index') }}">Win rate</a></li>
        @auth
          @if (auth()->user()->isAdmin())
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard admin</a></li>
          @endif
        @endauth
      </ul>
      <div class="d-flex align-items-center gap-2">
        @auth
          <span class="small text-secondary">{{ auth()->user()->username }}
            @if (auth()->user()->role !== 'user')<span class="badge text-bg-secondary">{{ auth()->user()->role }}</span>@endif
          </span>
          <a class="btn btn-sm btn-outline-primary" href="{{ route('profile.edit') }}">Profil</a>
          <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button class="btn btn-sm btn-outline-secondary">Keluar</button>
          </form>
        @else
          <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">Masuk</a>
          <a class="btn btn-sm btn-primary" href="{{ route('register') }}">Daftar</a>
        @endauth
      </div>
    </div>
  </div>
</nav>

<main class="container py-4" style="max-width:1100px">
  @if (session('status'))
    <div class="alert alert-success py-2">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger py-2">
      <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
