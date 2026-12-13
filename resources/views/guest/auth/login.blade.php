@extends('layouts.guest.app')

@section('title', 'Login')
@section('body-class', 'auth-page')

@section('content')
<section class="auth-section light-background">
  <div class="container">
    <div class="auth-card">
      <h2>Login</h2>
      <p class="auth-subtitle">Masuk untuk mengakses dashboard admin.</p>

      <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email"
                 class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="email" required autofocus>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror"
                 placeholder="Masukkan password" autocomplete="current-password" required>
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
          <label class="form-check-label" for="remember">Remember me</label>
          <a href="{{ route('password.request') }}" class="float-end">Lupa password?</a>
        </div>

        <button type="submit" class="btn-auth">Login</button>
      </form>

      <a href="{{ route('redirect.google') }}" class="btn btn-secondary w-100 mt-3">Login with Google</a>

      <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
    </div>
  </div>
</section>
@endsection
