@extends('layouts.app')

@section('title', 'Edit User')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="page-container">
    <div class="content-card admin-panel">
        <div class="admin-hero">
            <div>
                <h2>Edit User</h2>
                <p class="muted">Update member roles and review seller status.</p>
            </div>
            <span class="admin-pill">#{{ $user->user_id }}</span>
        </div>

        @if(session('success'))
            <div class="admin-alert success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="admin-alert error" role="alert">{{ $errors->first() }}</div>
        @endif

        @php
            $status = $user->sellerProfile->status ?? 'not applied';
        @endphp

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            
            <p class="form-required-legend"><span class="text-danger">*</span> indica campos de preenchimento obrigatório</p>

            <div class="form-group">
                <label>Username <span class="text-danger">*</span></label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-contrast" required>
            </div>

            <div class="form-group">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-contrast" required>
            </div>

            <div class="form-group">
                <label>Change Role <span class="text-danger">*</span></label>
                <select name="role" class="form-contrast" required>
                    <option value="user" {{ !$user->admin && (!$user->sellerProfile || $user->sellerProfile->status !== 'approved') ? 'selected' : '' }}>User</option>
                    <option value="seller" {{ $user->sellerProfile && $user->sellerProfile->status === 'approved' ? 'selected' : '' }}>Seller</option>
                    <option value="admin" {{ $user->admin ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Seller Status</label>
                <div>
                    <span class="admin-status-pill {{ \Illuminate\Support\Str::slug($status, '-') }}">
                        {{ \Illuminate\Support\Str::headline($status) }}
                    </span>
                </div>
            </div>

            <div class="admin-action-group">
                <button type="submit" class="button button-primary">Update User</button>
                <a href="{{ route('admin.users.index') }}" class="button button-secondary">Back to users</a>
            </div>
        </form>
    </div>
</div>
@endsection