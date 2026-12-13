<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Lupa Password — MolePedia</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/auth-neo.css') }}?v={{ filemtime(public_path('css/auth-neo.css')) }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body>
<div class="shell solo">
  <a href="{{ route('home') }}" class="logo">Mole<span>Pedia</span></a>
  <main class="formside">
    <section class="card">
      <form class="in" method="POST" action="{{ route('forgot.send') }}">
        @csrf
        <div class="head">
          <div class="badge"><svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></div>
          <div><h2>Lupa password?</h2><p>Masukkan email akunmu. Kami kirim kode OTP untuk membuat password baru.</p></div>
        </div>

        <label class="f">Email
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="kamu@email.com" autocomplete="email" required autofocus></div>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </label>

        <button type="submit" class="go">Kirim kode OTP</button>
        <a href="{{ route('login') }}" class="back">Kembali ke login</a>
      </form>
    </section>
  </main>
</div>
</body>
</html>