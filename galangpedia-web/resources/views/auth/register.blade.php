<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Daftar — MolePedia</title>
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
      <form class="in" method="POST" action="{{ route('register.submit') }}">
        @csrf
        <div class="head">
          <div class="badge"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></div>
          <div><h2>Buat akun baru</h2><p>Setelah mengisi data, kami kirim kode OTP ke email untuk verifikasi.</p></div>
        </div>

        <label class="f">Username
          <div class="box"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></svg>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Nama pengguna" autocomplete="username" required autofocus></div>
          @error('username') <div class="err">{{ $message }}</div> @enderror
        </label>
        <label class="f">Email
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="kamu@email.com" autocomplete="email" required></div>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </label>
        <label class="f">Password
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" id="pw-r" name="password" placeholder="Buat password" autocomplete="new-password" required>
            <button type="button" class="eye" data-t="pw-r" aria-label="Tampilkan password"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </label>
        <label class="f">Ulangi password
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" id="pw-r2" name="password_confirmation" placeholder="Ketik ulang password" autocomplete="new-password" required>
            <button type="button" class="eye" data-t="pw-r2" aria-label="Tampilkan password"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
        </label>

        <button type="submit" class="go">Daftar dan kirim OTP</button>
        <a href="{{ route('home') }}" class="back"><svg viewBox="0 0 24 24"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>Kembali ke beranda</a>
      </form>
      <div class="switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></div>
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