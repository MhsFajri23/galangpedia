@extends('layouts.app')
@section('title', 'Ganti password — MLBBpedia')

@section('content')
<div class="mb-3"><h1 class="h4 mb-0">Ganti password</h1></div>

@if (session('status'))
  <div class="alert alert-success py-2" style="max-width:480px">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="card" style="max-width:480px">
  @csrf @method('PUT')
  <div class="card-body">
    <div class="mb-3">
      <label class="form-label" for="cp">Password saat ini</label>
      <input type="password" id="cp" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
      @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label class="form-label" for="np">Password baru</label>
      <input type="password" id="np" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
      @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label class="form-label" for="np2">Ulangi password baru</label>
      <input type="password" id="np2" name="password_confirmation" class="form-control" autocomplete="new-password" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
  </div>
</form>
@endsection