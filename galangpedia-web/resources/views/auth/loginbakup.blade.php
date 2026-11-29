@extends('layouts.mlbb')

@section('title', 'Masuk — MLBBpedia')

@section('content')
<div class="auth-card">
    <h1>Masuk</h1>
    <p class="sub">Masukkan email dan password. Kode OTP akan dikirim ke email kamu.</p>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <label class="field">Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        </label>
        @error('email') <div class="err">{{ $message }}</div> @enderror

        <label class="field">Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        @error('password') <div class="err">{{ $message }}</div> @enderror

        <button class="btn" type="submit">Kirim Kode OTP</button>
    </form>

    <p class="alt">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
