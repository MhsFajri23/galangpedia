<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk — MLBBpedia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">
<div class="auth-shell">

  {{-- ===== Kiri: gambar (taruh file di public/img/login-bg.jpg) ===== --}}
  <aside class="auth-visual">
    <div class="eyebrow">MLBBpedia</div>
    <h2>Kenali hero.<br>Kuasai Land of Dawn.</h2>
    <p>Jelajahi hero, racik build item, dan susun komposisi tim terbaikmu.</p>
  </aside>

  {{-- ===== Kanan: form ===== --}}
  <main class="auth-panel">
    <div class="auth-main">
      <a href="/" class="back">&larr; Kembali ke beranda</a>

      <h1>Selamat datang</h1>
      <p class="sub">Masukkan email dan password. Kode OTP akan dikirim ke email kamu.</p>

      @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <label class="field">
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus autocomplete="email">
          </div>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </label>

        <label class="field">
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" name="password" id="password" placeholder="Password" required autocomplete="current-password">
            <button type="button" class="toggle-pass" onclick="togglePass()" aria-label="Tampilkan password">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </label>

        <button type="submit" class="btn">Kirim Kode OTP</button>
      </form>

      <p class="alt">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
  </main>

</div>

<script>
  function togglePass(){
    const i = document.getElementById('password');
    i.type = i.type === 'password' ? 'text' : 'password';
  }
</script>
</body>
</html>