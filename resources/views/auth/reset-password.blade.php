@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <h1>Reset your password</h1>

        @if (session('status'))
            <p class="success" role="status">
                {{ session('status') }}
            </p>
        @endif

        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">E-mail</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ $email ?? old('email') }}"
            required
            autofocus
            autocomplete="email"
        >
        @error('email')
            <span class="error" role="alert">
                {{ $message }}
            </span>
        @enderror

        <label for="password">New password</label>
        <input
            id="password"
            name="password"
            type="password"
            required
            autocomplete="new-password"
        >
        @error('password')
            <span class="error" role="alert">
                {{ $message }}
            </span>
        @enderror

        <label for="password_confirmation">Confirm new password</label>
        <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            required
            autocomplete="new-password"
        >

        <button type="submit">Reset password</button>

        <p>
            <a href="{{ route('login') }}">Back to login</a>
        </p>
    </form>
@endsection
