@extends('layouts.guest.app')

@section('title', 'Lupa Password')
@section('body-class', 'auth-page')

@section('content')
<section class="auth-section light-background">
  <div class="container">
    <div class="auth-card">
      <h2>Lupa Password</h2>
      <p class="auth-subtitle">Masukkan email akun Anda dan password baru.</p>

      <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email"
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="email" required autofocus>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password Baru</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror"
                 placeholder="Minimal 8 karakter" autocomplete="new-password" required>
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
          <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
          <input type="password" id="password_confirmation" name="password_confirmation"
                 class="form-control" placeholder="Ulangi password baru" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn-auth">Reset Password</button>
      </form>

      <p class="auth-switch">Ingat password? <a href="{{ route('login') }}">Login</a></p>
    </div>
  </div>
</section>
@endsection
