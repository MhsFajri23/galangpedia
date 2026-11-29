<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar — MLBBpedia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">
<div class="auth-shell">

  {{-- ===== Kiri: gambar (diatur di auth.css) ===== --}}
  <aside class="auth-visual">
    <div class="eyebrow">MLBBpedia</div>
    <h2>Gabung dan<br>kuasai arena.</h2>
    <p>Buat akun untuk menyimpan hero favorit, build andalan, dan komposisi timmu.</p>
  </aside>

  {{-- ===== Kanan: form ===== --}}
  <main class="auth-panel">
    <div class="auth-main">
      <a href="/" class="back">&larr; Kembali ke beranda</a>

      <h1>Buat Akun</h1>
      <p class="sub">Setelah mengisi data, kami kirim kode OTP ke email untuk verifikasi.</p>

      <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <label class="field">
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></svg>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required autofocus autocomplete="username">
          </div>
          @error('username') <div class="err">{{ $message }}</div> @enderror
        </label>

        <label class="field">
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autocomplete="email">
          </div>
          @error('email') <div class="err">{{ $message }}</div> @enderror
        </label>

        <label class="field">
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" name="password" id="password" placeholder="Password" required autocomplete="new-password">
            <button type="button" class="toggle-pass" data-target="password" aria-label="Tampilkan password">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          @error('password') <div class="err">{{ $message }}</div> @enderror
        </label>

        <label class="field">
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">
            <button type="button" class="toggle-pass" data-target="password_confirmation" aria-label="Tampilkan password">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </label>

        <button type="submit" class="btn">Daftar &amp; Kirim OTP</button>
      </form>

      <p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
  </main>

</div>

<script>
  document.querySelectorAll('.toggle-pass').forEach(function(btn){
    btn.addEventListener('click', function(){
      var i = document.getElementById(btn.dataset.target);
      i.type = i.type === 'password' ? 'text' : 'password';
    });
  });
</script>
</body>
</html>