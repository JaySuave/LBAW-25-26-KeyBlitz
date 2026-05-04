@extends('layouts.app')

@section('content')
<div class="page-container">
        <div class="content-card">
<h1>Login</h1>
<form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf
        
        <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

        <label for="email">E-mail <span class="text-danger">*</span></label>
        <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                inputmode="email"
                autocomplete="email"
        >
        @error('email')
                <span id="email-error" class="error" role="alert">
                        {{ $message }}
                </span>
        @enderror

        <label for="password" >Password <span class="text-danger">*</span></label>
        <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
        >
        @error('password')
                <span id="password-error" class="error" role="alert">
                        {{ $message }}
                </span>
        @enderror

        <div class="remember-field">
                <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                >
                <label for="remember">Remember me</label>
        </div>

        {{-- Forgot Password Link --}}
        <div class="forgot-password">
                @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                                Forgot your password?
                        </a>
                @endif
        </div>

                <div class="auth-actions">
                        <button type="submit" class="button button-primary">Login</button>
                        <a class="button button-secondary" href="{{ route('register') }}">Register</a>
                </div>

        @if (session('status'))
                <p class="success" role="status">{{ session('status') }}</p>
        @endif
</form>
        </div>
</div>
@endsection