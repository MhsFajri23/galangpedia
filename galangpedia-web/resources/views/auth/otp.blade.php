<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Verifikasi OTP — MolePedia</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Mega:wght@600;800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/auth-neo.css') }}?v={{ filemtime(public_path('css/auth-neo.css')) }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
</head>
<body>
<div class="shell solo">

  <a href="{{ route('home') }}" class="logo">Mole<span>Pedia</span></a>

  <main class="formside">
    <section class="card">
      <div class="in">
        <div class="head">
          <div class="badge"><svg viewBox="0 0 24 24"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/><path d="m9 12 2 2 4-4"/></svg></div>
          <div><h2>Verifikasi OTP</h2><p>Kode 6 digit dikirim ke <strong>{{ $maskedEmail }}</strong>. Berlaku {{ $ttl }} menit.</p></div>
        </div>

        @if (session('status'))
          <div class="flash">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}">
          @csrf
          <div class="f" role="group" aria-label="Kode OTP">Kode OTP
            <div class="otp"><input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit 1" autocomplete="one-time-code"><input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit 2"><input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit 3"><input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit 4"><input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit 5"><input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit 6"></div>
            <input type="hidden" name="code" id="code">
            @error('code') <div class="err">{{ $message }}</div> @enderror
          </div>
          <button type="submit" class="go">Verifikasi</button>
        </form>

        <form method="POST" action="{{ route('otp.resend') }}">
          @csrf
          <button type="submit" class="ghost" id="resendBtn" {{ $wait > 0 ? 'disabled' : '' }}>Kirim ulang kode<span id="cd"></span></button>
        </form>

        <a href="{{ route(['register' => 'register', 'reset' => 'forgot.show'][$purpose ?? ''] ?? 'login') }}" class="back"><svg viewBox="0 0 24 24"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>Kembali</a>
      </div>
    </section>
  </main>
</div>

<script>
  var boxes = [].slice.call(document.querySelectorAll('.otp input')), code = document.getElementById('code');
  function sync(){ code.value = boxes.map(function(b){ return b.value; }).join(''); }
  boxes.forEach(function(b, i){
    b.addEventListener('input', function(){
      b.value = b.value.replace(/\D/g, '').slice(0, 1); sync();
      if (b.value && i < 5) boxes[i + 1].focus();
    });
    b.addEventListener('keydown', function(e){
      if (e.key === 'Backspace' && !b.value && i > 0) { boxes[i - 1].value = ''; boxes[i - 1].focus(); sync(); }
    });
    b.addEventListener('paste', function(e){
      var t = ((e.clipboardData || window.clipboardData).getData('text') || '').replace(/\D/g, '').slice(0, 6);
      if (!t) return;
      e.preventDefault();
      t.split('').forEach(function(c, k){ boxes[k].value = c; });
      sync(); boxes[Math.min(t.length, 5)].focus();
    });
  });
  boxes[0].focus();

  /* Hitung mundur tombol kirim ulang (detik tersisa dari server) */
  (function(){
    var left = {{ (int) $wait }}, btn = document.getElementById('resendBtn'), cd = document.getElementById('cd');
    function tick(){
      if (left > 0) { btn.disabled = true; cd.textContent = ' (' + left + ' dtk)'; left--; setTimeout(tick, 1000); }
      else { btn.disabled = false; cd.textContent = ''; }
    }
    tick();
  })();
</script>
</body>
</html>