@extends('layouts.app')

@section('content')
<div class="page-container">
    <div class="content-card">
        <form class="auth-form" method="POST" action="{{ route('password.email') }}">
            @csrf

            <h1>Forgot your password?</h1>

            <p>Enter your email and we’ll send you a link to reset your password.</p>
            
            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

            @if (session('status'))
                <p class="success" role="status">
                    {{ session('status') }}
                </p>
            @endif

            <label for="email">E-mail <span class="text-danger">*</span></label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
            >
            @error('email')
                <span class="error" role="alert">
                    {{ $message }}
                </span>
            @enderror

            <div class="auth-actions">
                <button type="submit" class="button button-primary">Send reset link</button>
                <a class="button button-secondary" href="{{ route('login') }}">Back to login</a>
            </div>
        </form>
    </div>
</div>
@endsection
