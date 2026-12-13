<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Password Baru — MolePedia</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/auth-neo.css') }}?v={{ filemtime(public_path('css/auth-neo.css')) }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body>
<div class="shell solo">
  <a href="{{ route('home') }}" class="logo">Mole<span>Pedia</span></a>
  <main class="formside">
    <section class="card">
      <form class="in" method="POST" action="{{ route('reset.update') }}">
        @csrf
        <div class="head">
          <div class="badge"><svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></div>
          <div><h2>Buat password baru</h2><p>Minimal 8 karakter, mengandung huruf dan angka.</p></div>
        </div>

        <label class="f">Password baru
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" name="password" placeholder="Password baru" autocomplete="new-password" required autofocus></div>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </label>
        <label class="f">Ulangi password
          <div class="box"><svg class="i" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" name="password_confirmation" placeholder="Ketik ulang password" autocomplete="new-password" required></div>
        </label>

        <button type="submit" class="go">Simpan password</button>
      </form>
    </section>
  </main>
</div>
</body>
</html>