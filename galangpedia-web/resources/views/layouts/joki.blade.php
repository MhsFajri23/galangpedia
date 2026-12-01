<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Joki Rank') · Galangpedia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/joki.css') }}">
  @stack('head')
</head>
<body class="jk">
<div class="jk-wrap">
  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <a class="jk-brand me-auto" href="{{ url('/draft') }}">Galangpedia</a>
    @auth
      <a class="jk-pill" href="{{ route('joki.orders') }}">Pesanan saya</a>
      @if (auth()->user()->isAdmin())<a class="jk-pill" href="{{ route('admin.joki.index') }}">Kelola joki</a>@endif
      <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf
        <button class="jk-pill jk-pill-out">Keluar ({{ auth()->user()->username }})</button></form>
    @else
      <a class="jk-pill jk-pill-main" href="{{ route('login') }}">Masuk</a>
    @endauth
  </div>

  <ul class="nav nav-tabs jk-tabs mb-4">
    <li class="nav-item"><a class="nav-link" href="{{ url('/draft') }}">Saran Draft Pick</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/draft#ensiklopedia') }}">Hero Encyclopedia</a></li>
    <li class="nav-item"><a class="nav-link active" href="{{ route('joki.index') }}">Joki Rank</a></li>
  </ul>

  @if (session('status'))<div class="jk-alert ok">{{ session('status') }}</div>@endif
  @if (session('error'))<div class="jk-alert bad">{{ session('error') }}</div>@endif

  @yield('content')
</div>
@stack('scripts')
</body>
</html>
