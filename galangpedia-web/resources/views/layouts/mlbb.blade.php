<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ensiklopedia MLBB')</title>
    <link rel="stylesheet" href="{{ asset('css/encyclopedia.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <header class="nav">
        <div class="nav-in">
            <a class="brand" href="{{ url('/') }}">MLBB<span>pedia</span></a>
            <a class="lnk" href="{{ url('/') }}">Beranda</a>
            <a class="lnk" href="{{ url('/draft') }}">Analisis Draft</a>
            <a class="lnk {{ request()->routeIs('heroes.*') ? 'on' : '' }}" href="{{ route('heroes.index') }}">Hero</a>

            <div class="nav-right">
                @auth
                    <span class="who">{{ auth()->user()->username }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-out" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="lnk" href="{{ route('login') }}">Masuk</a>
                    <a class="lnk on" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="wrap">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
