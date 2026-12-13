<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Masuk — MolePedia</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/auth-neo.css') }}?v={{ filemtime(public_path('css/auth-neo.css')) }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body>
<div class="shell">

  <aside class="brandside">
    <a href="{{ route('home') }}" class="logo">Mole<span>Pedia</span></a>
    <div class="slide on">
      <img src="{{ asset('img/heroes/natancollec.jpg') }}" alt="" onload="this.parentNode.classList.add('has')" onerror="this.remove()">
      <em class="hint">Taruh gambar di sini<small>public/img/auth/auth.jpg</small></em>
      <div class="cap"><h1>Kenali hero, kuasai arena</h1><p>Jelajahi hero dan racik build terbaikmu.</p></div>
    </div>
  </aside>

  <main class="formside">
    <section class="card">
      <form class="in" method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="head">
          <div class="badge"><svg viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg></div>
          <div><h2>Masuk ke akunmu</h2><p>Masukkan email dan password.</p></div>
        </div>

        @if (session('status'))
          <div class="flash">{{ session('status') }}</div>
        @endif

        <label class="f">Email
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="kamu@email.com" autocomplete="email" required autofocus></div>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </label>
        <label class="f">Password
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" id="pw-l" name="password" placeholder="Password kamu" autocomplete="current-password" required>
            <button type="button" class="eye" data-t="pw-l" aria-label="Tampilkan password"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </label>

        <div class="forgot-row"><a href="{{ route('forgot.show') }}">Lupa password?</a></div>

        <button type="submit" class="go">Masuk</button>
        <a href="{{ route('home') }}" class="back"><svg viewBox="0 0 24 24"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>Kembali ke beranda</a>
      </form>
      <div class="switch">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></div>
    </section>
  </main>
</div>

<script>
  document.querySelectorAll('.eye').forEach(function(b){
    b.addEventListener('click', function(){
      var i = document.getElementById(b.dataset.t);
      i.type = i.type === 'password' ? 'text' : 'password';
      b.setAttribute('aria-pressed', i.type === 'text');
    });
  });
</script>
</body>
</html>