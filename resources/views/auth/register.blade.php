@extends('layouts.app')

@section('content')
<div class="page-container">
  <div class="content-card">
<h1>Register</h1>
<form class="auth-form" method="POST" action="{{ route('register') }}">
    @csrf
    
    <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

    <label for="username">Username <span class="text-danger">*</span></label>
    <input
        id="username"
        type="text"
        name="username"
        value="{{ old('username') }}"
        required
        autofocus
      autocomplete="username"
      pattern="[A-Za-z0-9_.]{3,20}"
      maxlength="20"
    >
    @error('username')
      <span id="username-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="email">E-Mail Address <span class="text-danger">*</span></label>
    <input
        id="email"
        type="email"
        name="email"
        value="{{ old('email') }}"
        required
        autocomplete="email"
        inputmode="email"
    >
    @error('email')
      <span id="email-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="password">Password <span class="text-danger">*</span></label>
    <input
        id="password"
        type="password"
        name="password"
        required
        autocomplete="new-password"
        minlength="8"
        maxlength="64"
        pattern="(?=.*[A-Za-z])(?=.*\d).+"
    >
    @error('password')
      <span id="password-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="password-confirm">Confirm Password <span class="text-danger">*</span></label>
    <input
        id="password-confirm"
        type="password"
        name="password_confirmation"
        required
        autocomplete="new-password"
        minlength="8"
        maxlength="64"
        pattern="(?=.*[A-Za-z])(?=.*\d).+"
    >

      <p class="muted">Passwords must be 8-64 characters and include both letters and numbers.</p>

    <div class="auth-actions">
      <button type="submit" class="button button-primary">Register</button>
      <a class="button button-secondary" href="{{ route('login') }}">Login</a>
    </div>
</form>
  </div>
</div>
@endsection