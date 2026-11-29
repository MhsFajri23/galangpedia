@extends('layouts.mlbb')

@section('title', 'Daftar — MLBBpedia')

@section('content')
<div class="auth-card">
    <h1>Buat Akun</h1>
    <p class="sub">Setelah mengisi data, kami kirim kode OTP ke email untuk verifikasi.</p>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <label class="field">Username
            <input type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username">
        </label>
        @error('username') <div class="err">{{ $message }}</div> @enderror

        <label class="field">Email
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        </label>
        @error('email') <div class="err">{{ $message }}</div> @enderror

        <label class="field">Password
            <input type="password" name="password" required autocomplete="new-password">
        </label>
        @error('password') <div class="err">{{ $message }}</div> @enderror

        <label class="field">Ulangi Password
            <input type="password" name="password_confirmation" required autocomplete="new-password">
        </label>

        <button class="btn" type="submit">Daftar &amp; Kirim OTP</button>
    </form>

    <p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
