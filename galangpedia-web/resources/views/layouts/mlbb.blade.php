<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Ensiklopedia MLBB')</title>
    <link rel="stylesheet" href="{{ asset('css/encyclopedia.css') }}?v={{ filemtime(public_path('css/encyclopedia.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body>
    <header class="nav">
        <div class="nav-in">
            <a class="brand" href="{{ url('/') }}">Mole<span>Pedia</span></a>
            <a class="lnk" href="{{ url('/') }}">Beranda</a>
            <a class="lnk" href="{{ url('/draft') }}">Analisis Draft</a>
            <a class="lnk {{ request()->routeIs('heroes.*') ? 'on' : '' }}" href="{{ route('heroes.index') }}">Hero</a>
        </div>
    </header>

    <main class="wrap">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
