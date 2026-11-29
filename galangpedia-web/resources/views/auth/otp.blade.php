@extends('layouts.mlbb')

@section('title', 'Verifikasi OTP — MLBBpedia')

@section('content')
<div class="auth-card">
    <h1>Verifikasi OTP</h1>
    <p class="sub">Kode 6 digit dikirim ke <strong>{{ $maskedEmail }}</strong>. Berlaku {{ $ttl }} menit.</p>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf
        <label class="field">Kode OTP
            <input class="otp-input" type="text" name="code" inputmode="numeric" pattern="[0-9]*"
                   maxlength="6" autocomplete="one-time-code" required autofocus>
        </label>
        @error('code') <div class="err">{{ $message }}</div> @enderror

        <button class="btn" type="submit">Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}">
        @csrf
        <button class="btn ghost" id="resendBtn" type="submit" {{ $wait > 0 ? 'disabled' : '' }}>
            Kirim ulang kode<span id="cd"></span>
        </button>
    </form>

    <p class="alt"><a href="{{ route($purpose === 'register' ? 'register' : 'login') }}">&larr; Kembali</a></p>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        let left = {{ (int) $wait }};
        const btn = document.getElementById('resendBtn');
        const cd = document.getElementById('cd');
        function tick() {
            if (left > 0) {
                btn.disabled = true;
                cd.textContent = ' (' + left + ' dtk)';
                left--;
                setTimeout(tick, 1000);
            } else {
                btn.disabled = false;
                cd.textContent = '';
            }
        }
        tick();
    })();
</script>
@endpush
