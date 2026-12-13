@extends('layouts.guest.app')

@section('title', 'Atur Password')
@section('body-class', 'auth-page')

@section('content')
<section class="auth-section light-background">
  <div class="container">
    <div class="auth-card">
      <h2>Atur Password</h2>
      <p class="auth-subtitle">Buat password baru untuk akun Anda.</p>

      <form action="{{ route('password.reset.process') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email"
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email', $email) }}" autocomplete="email" required>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password Baru</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror"
                 placeholder="Minimal 8 karakter" autocomplete="new-password" required autofocus>
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
          <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
          <input type="password" id="password_confirmation" name="password_confirmation"
                 class="form-control" placeholder="Ulangi password baru" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn-auth">Simpan Password</button>
      </form>

      <p class="auth-switch">Kembali ke <a href="{{ route('login') }}">Login</a></p>
    </div>
  </div>
</section>
@endsection
